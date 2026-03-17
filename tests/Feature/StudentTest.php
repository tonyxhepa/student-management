<?php

use App\Models\Student;
use App\Models\StudentClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('redirects guests away from students index', function () {
    $this->get(route('students.index'))->assertRedirect(route('login'));
});

it('shows students index to authenticated users', function () {
    $this->actingAs($this->user)
        ->get(route('students.index'))
        ->assertSuccessful()
        ->assertViewIs('students.index');
});

it('can create a student', function () {
    $class = StudentClass::factory()->create();
    $data = Student::factory()->make(['class_id' => $class->id])->toArray();

    $this->actingAs($this->user)
        ->post(route('students.store'), $data)
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', ['email' => $data['email']]);
});

it('validates required fields when creating a student', function (string $field) {
    $class = StudentClass::factory()->create();
    $data = Student::factory()->make(['class_id' => $class->id])->toArray();
    unset($data[$field]);

    $this->actingAs($this->user)
        ->post(route('students.store'), $data)
        ->assertSessionHasErrors($field);
})->with(['first_name', 'last_name', 'email', 'date_of_birth', 'gender', 'class_id', 'status']);

it('validates email is unique when creating a student', function () {
    $existing = Student::factory()->create();
    $class = StudentClass::factory()->create();
    $data = Student::factory()->make(['email' => $existing->email, 'class_id' => $class->id])->toArray();

    $this->actingAs($this->user)
        ->post(route('students.store'), $data)
        ->assertSessionHasErrors('email');
});

it('shows a student', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->user)
        ->get(route('students.show', $student))
        ->assertSuccessful()
        ->assertViewIs('students.show');
});

it('can update a student', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->user)
        ->put(route('students.update', $student), [
            'first_name'    => 'Updated',
            'last_name'     => 'Name',
            'email'         => $student->email,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'gender'        => $student->gender,
            'class_id'      => $student->class_id,
            'status'        => $student->status,
        ])
        ->assertRedirect(route('students.show', $student));

    $this->assertDatabaseHas('students', ['id' => $student->id, 'first_name' => 'Updated']);
});

it('allows the same email when updating a student', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->user)
        ->put(route('students.update', $student), [
            'first_name'    => $student->first_name,
            'last_name'     => $student->last_name,
            'email'         => $student->email,
            'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
            'gender'        => $student->gender,
            'class_id'      => $student->class_id,
            'status'        => $student->status,
        ])
        ->assertRedirect(route('students.show', $student));
});

it('can soft delete a student', function () {
    $student = Student::factory()->create();

    $this->actingAs($this->user)
        ->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    $this->assertSoftDeleted('students', ['id' => $student->id]);
});

it('can filter students by search term', function () {
    $class = StudentClass::factory()->create();
    Student::factory()->create(['first_name' => 'Alice', 'class_id' => $class->id]);
    Student::factory()->create(['first_name' => 'Bob', 'class_id' => $class->id]);

    $response = $this->actingAs($this->user)
        ->get(route('students.index', ['search' => 'Alice']));

    $response->assertSuccessful();
    $students = $response->viewData('students');
    expect($students)->toHaveCount(1);
    expect($students->first()->first_name)->toBe('Alice');
});

it('can filter students by status', function () {
    $class = StudentClass::factory()->create();
    Student::factory()->create(['status' => 'active', 'class_id' => $class->id]);
    Student::factory()->create(['status' => 'graduated', 'class_id' => $class->id]);

    $response = $this->actingAs($this->user)
        ->get(route('students.index', ['status' => 'active']));

    $students = $response->viewData('students');
    expect($students->every(fn ($s) => $s->status === 'active'))->toBeTrue();
});
