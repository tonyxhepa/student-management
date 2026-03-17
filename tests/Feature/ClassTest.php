<?php

use App\Models\StudentClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('redirects guests away from classes index', function () {
    $this->get(route('classes.index'))->assertRedirect(route('login'));
});

it('shows classes index to authenticated users', function () {
    $this->actingAs($this->user)
        ->get(route('classes.index'))
        ->assertSuccessful()
        ->assertViewIs('classes.index');
});

it('can create a class', function () {
    $this->actingAs($this->user)
        ->post(route('classes.store'), [
            'name'          => 'Grade 10',
            'section'       => 'A',
            'academic_year' => 2026,
            'capacity'      => 30,
        ])
        ->assertRedirect(route('classes.index'));

    $this->assertDatabaseHas('classes', ['name' => 'Grade 10', 'section' => 'A']);
});

it('validates required fields when creating a class', function (string $field) {
    $data = [
        'name'          => 'Grade 10',
        'academic_year' => 2026,
        'capacity'      => 30,
    ];
    unset($data[$field]);

    $this->actingAs($this->user)
        ->post(route('classes.store'), $data)
        ->assertSessionHasErrors($field);
})->with(['name', 'academic_year', 'capacity']);

it('shows a class', function () {
    $class = StudentClass::factory()->create();

    $this->actingAs($this->user)
        ->get(route('classes.show', $class))
        ->assertSuccessful()
        ->assertViewIs('classes.show');
});

it('can update a class', function () {
    $class = StudentClass::factory()->create();

    $this->actingAs($this->user)
        ->put(route('classes.update', $class), [
            'name'          => 'Updated Class',
            'section'       => 'B',
            'academic_year' => 2026,
            'capacity'      => 25,
        ])
        ->assertRedirect(route('classes.show', $class));

    $this->assertDatabaseHas('classes', ['id' => $class->id, 'name' => 'Updated Class']);
});

it('can delete a class', function () {
    $class = StudentClass::factory()->create();

    $this->actingAs($this->user)
        ->delete(route('classes.destroy', $class))
        ->assertRedirect(route('classes.index'));

    $this->assertDatabaseMissing('classes', ['id' => $class->id]);
});
