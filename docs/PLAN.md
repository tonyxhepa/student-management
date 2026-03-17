# 🎓 Laravel Student Management System — Complete Guide

A step-by-step guide to building a full-featured Student Management application using Laravel.

---

## 📋 Table of Contents

1. [Prerequisites](#prerequisites)
2. [Project Setup](#project-setup)
3. [Database Configuration](#database-configuration)
4. [Migrations](#migrations)
5. [Models & Relationships](#models--relationships)
6. [Controllers](#controllers)
7. [Routes](#routes)
8. [Views (Blade Templates)](#views-blade-templates)
9. [Authentication](#authentication)
10. [Validation](#validation)
11. [Search & Filtering](#search--filtering)
12. [File Uploads (Student Photo)](#file-uploads-student-photo)
13. [Seeding & Factories](#seeding--factories)
14. [Testing](#testing)
15. [Deployment Checklist](#deployment-checklist)

---

## Prerequisites

Before starting, make sure you have the following installed:

| Tool               | Version     |
| ------------------ | ----------- |
| PHP                | >= 8.1      |
| Composer           | >= 2.x      |
| Laravel            | >= 10.x     |
| MySQL / PostgreSQL | >= 8.0 / 13 |
| Node.js & NPM      | >= 18.x     |

---

## Project Setup

### 1. Create a New Laravel Project

```bash
composer create-project laravel/laravel student-management
cd student-management
```

### 2. Install Frontend Dependencies

```bash
npm install && npm run dev
```

### 3. Install Useful Packages

```bash
# Laravel Breeze for authentication scaffolding

# Optional: Laravel Excel for exporting student data
composer require maatwebsite/excel

# Optional: Intervention Image for photo handling
composer require intervention/image
```

---

## Database Configuration

Edit your `.env` file to configure the database connection:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

Then create the database:

```sql
CREATE DATABASE student_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## Migrations

### 1. Students Table

```bash
php artisan make:migration create_students_table
```

```php
// database/migrations/xxxx_create_students_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('address')->nullable();
            $table->string('photo')->nullable();
            $table->foreignId('class_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['active', 'inactive', 'graduated'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
```

### 2. Classes Table

```bash
php artisan make:migration create_classes_table
```

```php
Schema::create('classes', function (Blueprint $table) {
    $table->id();
    $table->string('name');           // e.g. "Grade 10-A"
    $table->string('section')->nullable();
    $table->year('academic_year');
    $table->unsignedInteger('capacity')->default(30);
    $table->timestamps();
});
```

### 3. Grades Table

```bash
php artisan make:migration create_grades_table
```

```php
Schema::create('grades', function (Blueprint $table) {
    $table->id();
    $table->foreignId('student_id')->constrained()->onDelete('cascade');
    $table->string('subject');
    $table->decimal('score', 5, 2);
    $table->string('semester');
    $table->year('year');
    $table->timestamps();
});
```

### 4. Run All Migrations

```bash
php artisan migrate
```

---

## Models & Relationships

### Student Model

```bash
php artisan make:model Student
```

```php
// app/Models/Student.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'first_name', 'last_name', 'email', 'phone',
        'date_of_birth', 'gender', 'address', 'photo',
        'class_id', 'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    // Accessor: Full Name
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Relationships
    public function class(): BelongsTo
    {
        return $this->belongsTo(StudentClass::class, 'class_id');
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('first_name', 'like', "%{$term}%")
              ->orWhere('last_name', 'like', "%{$term}%")
              ->orWhere('email', 'like', "%{$term}%");
        });
    }
}
```

### StudentClass Model

```bash
php artisan make:model StudentClass
```

```php
// app/Models/StudentClass.php

class StudentClass extends Model
{
    protected $table = 'classes';

    protected $fillable = ['name', 'section', 'academic_year', 'capacity'];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function getFullNameAttribute(): string
    {
        return $this->section
            ? "{$this->name} — {$this->section}"
            : $this->name;
    }
}
```

### Grade Model

```php
// app/Models/Grade.php

class Grade extends Model
{
    protected $fillable = ['student_id', 'subject', 'score', 'semester', 'year'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getLetterGradeAttribute(): string
    {
        return match(true) {
            $this->score >= 90 => 'A',
            $this->score >= 80 => 'B',
            $this->score >= 70 => 'C',
            $this->score >= 60 => 'D',
            default            => 'F',
        };
    }
}
```

---

## Controllers

### Generate Controllers

```bash
php artisan make:controller StudentController --resource
php artisan make:controller GradeController --resource
php artisan make:controller ClassController --resource
```

### StudentController (Full CRUD)

```php
// app/Http/Controllers/StudentController.php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentClass;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('class')->latest();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $students = $query->paginate(15)->withQueryString();
        $classes  = StudentClass::all();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = StudentClass::all();
        return view('students.create', compact('classes'));
    }

    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('students/photos', 'public');
        }

        Student::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        $student->load('class', 'grades');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = StudentClass::all();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $data['photo'] = $request->file('photo')
                ->store('students/photos', 'public');
        }

        $student->update($data);

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete(); // Soft delete

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
```

---

## Routes

```php
// routes/web.php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\GradeController;

Route::middleware(['auth'])->group(function () {

    Route::get('/', fn() => redirect()->route('students.index'));

    // Students
    Route::resource('students', StudentController::class);

    // Classes
    Route::resource('classes', ClassController::class);

    // Grades (nested under students)
    Route::resource('students.grades', GradeController::class)
        ->shallow();

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});
```

---

## Validation

### Store Request

```bash
php artisan make:request StoreStudentRequest
```

```php
// app/Http/Requests/StoreStudentRequest.php

public function rules(): array
{
    return [
        'first_name'    => ['required', 'string', 'max:100'],
        'last_name'     => ['required', 'string', 'max:100'],
        'email'         => ['required', 'email', 'unique:students,email'],
        'phone'         => ['nullable', 'string', 'max:20'],
        'date_of_birth' => ['required', 'date', 'before:today'],
        'gender'        => ['required', 'in:male,female,other'],
        'address'       => ['nullable', 'string', 'max:255'],
        'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        'class_id'      => ['required', 'exists:classes,id'],
        'status'        => ['required', 'in:active,inactive,graduated'],
    ];
}
```

### Update Request

```bash
php artisan make:request UpdateStudentRequest
```

```php
public function rules(): array
{
    $studentId = $this->route('student')->id;

    return [
        'first_name'    => ['required', 'string', 'max:100'],
        'last_name'     => ['required', 'string', 'max:100'],
        'email'         => ['required', 'email', "unique:students,email,{$studentId}"],
        'phone'         => ['nullable', 'string', 'max:20'],
        'date_of_birth' => ['required', 'date', 'before:today'],
        'gender'        => ['required', 'in:male,female,other'],
        'address'       => ['nullable', 'string', 'max:255'],
        'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        'class_id'      => ['required', 'exists:classes,id'],
        'status'        => ['required', 'in:active,inactive,graduated'],
    ];
}
```

---

## Views (Blade Templates)

### Layout (`resources/views/layouts/app.blade.php`)

```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management — @yield('title', 'Home')</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body>
    <nav>
        <a href="{{ route('students.index') }}">Students</a>
        <a href="{{ route('classes.index') }}">Classes</a>
        <a href="{{ route('dashboard') }}">Dashboard</a>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>
```

### Student Index (`resources/views/students/index.blade.php`)

```html
@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="page-header">
    <h1>All Students</h1>
    <a href="{{ route('students.create') }}" class="btn btn-primary">+ Add Student</a>
</div>

{{-- Search & Filters --}}
<form method="GET" action="{{ route('students.index') }}">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email...">
    <select name="status">
        <option value="">All Statuses</option>
        <option value="active"    @selected(request('status') === 'active')>Active</option>
        <option value="inactive"  @selected(request('status') === 'inactive')>Inactive</option>
        <option value="graduated" @selected(request('status') === 'graduated')>Graduated</option>
    </select>
    <select name="class_id">
        <option value="">All Classes</option>
        @foreach($classes as $class)
            <option value="{{ $class->id }}" @selected(request('class_id') == $class->id)>
                {{ $class->full_name }}
            </option>
        @endforeach
    </select>
    <button type="submit">Filter</button>
    <a href="{{ route('students.index') }}">Reset</a>
</form>

{{-- Students Table --}}
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Photo</th>
            <th>Name</th>
            <th>Email</th>
            <th>Class</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($students as $student)
        <tr>
            <td>{{ $student->id }}</td>
            <td>
                @if($student->photo)
                    <img src="{{ Storage::url($student->photo) }}" width="40" height="40" style="border-radius:50%">
                @else
                    <span>N/A</span>
                @endif
            </td>
            <td>{{ $student->full_name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->class->full_name ?? '—' }}</td>
            <td><span class="badge badge-{{ $student->status }}">{{ ucfirst($student->status) }}</span></td>
            <td>
                <a href="{{ route('students.show', $student) }}">View</a>
                <a href="{{ route('students.edit', $student) }}">Edit</a>
                <form method="POST" action="{{ route('students.destroy', $student) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Delete this student?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7">No students found.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $students->links() }}
@endsection
```

### Create/Edit Form (`resources/views/students/create.blade.php`)

```html
@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
<h1>Add New Student</h1>

<form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
        <label>First Name *</label>
        <input type="text" name="first_name" value="{{ old('first_name') }}" required>
        @error('first_name') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label>Last Name *</label>
        <input type="text" name="last_name" value="{{ old('last_name') }}" required>
        @error('last_name') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label>Email *</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" value="{{ old('phone') }}">
    </div>

    <div class="form-group">
        <label>Date of Birth *</label>
        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
        @error('date_of_birth') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label>Gender *</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="male"   @selected(old('gender') === 'male')>Male</option>
            <option value="female" @selected(old('gender') === 'female')>Female</option>
            <option value="other"  @selected(old('gender') === 'other')>Other</option>
        </select>
        @error('gender') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label>Class *</label>
        <select name="class_id" required>
            <option value="">Select Class</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}" @selected(old('class_id') == $class->id)>
                    {{ $class->full_name }}
                </option>
            @endforeach
        </select>
        @error('class_id') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label>Address</label>
        <textarea name="address">{{ old('address') }}</textarea>
    </div>

    <div class="form-group">
        <label>Profile Photo</label>
        <input type="file" name="photo" accept="image/*">
        @error('photo') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label>Status *</label>
        <select name="status" required>
            <option value="active"    @selected(old('status', 'active') === 'active')>Active</option>
            <option value="inactive"  @selected(old('status') === 'inactive')>Inactive</option>
            <option value="graduated" @selected(old('status') === 'graduated')>Graduated</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Save Student</button>
    <a href="{{ route('students.index') }}">Cancel</a>
</form>
@endsection
```

---

## Authentication

```bash
# Already installed via Laravel Breeze
php artisan breeze:install blade
npm install && npm run dev
php artisan migrate
```

This scaffolds `/login`, `/register`, and `/dashboard` with full auth flow.

To protect all student routes, the `auth` middleware is already applied in `routes/web.php` as shown above.

For role-based access (admin vs teacher), install Spatie Permissions:

```bash
composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan migrate
```

Then seed roles:

```php
use Spatie\Permission\Models\Role;

Role::create(['name' => 'admin']);
Role::create(['name' => 'teacher']);
```

---

## Search & Filtering

The `scopeSearch` on the `Student` model (defined earlier) handles keyword searching. For more advanced filtering, consider a dedicated Filter class:

```php
// app/Filters/StudentFilter.php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class StudentFilter
{
    public function apply(Builder $query, array $filters): Builder
    {
        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['class_id'])) {
            $query->where('class_id', $filters['class_id']);
        }

        if (!empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        return $query;
    }
}
```

Usage in controller:

```php
$filter   = new StudentFilter();
$students = $filter->apply(Student::with('class'), $request->only(['search', 'status', 'class_id', 'gender']))
    ->latest()
    ->paginate(15)
    ->withQueryString();
```

---

## File Uploads (Student Photo)

### Storage Setup

```bash
php artisan storage:link
```

### Handling Uploads (in `StudentController`)

```php
if ($request->hasFile('photo')) {
    // Delete old photo if updating
    if (isset($student) && $student->photo) {
        Storage::disk('public')->delete($student->photo);
    }

    $path = $request->file('photo')->store('students/photos', 'public');
    $data['photo'] = $path;
}
```

### Displaying in Blade

```html
<img src="{{ $student->photo ? Storage::url($student->photo) : asset('img/default-avatar.png') }}"
     alt="{{ $student->full_name }}"
     class="student-avatar">
```

---

## Seeding & Factories

### Student Factory

```bash
php artisan make:factory StudentFactory --model=Student
```

```php
// database/factories/StudentFactory.php

public function definition(): array
{
    return [
        'first_name'    => fake()->firstName(),
        'last_name'     => fake()->lastName(),
        'email'         => fake()->unique()->safeEmail(),
        'phone'         => fake()->phoneNumber(),
        'date_of_birth' => fake()->dateTimeBetween('-25 years', '-5 years')->format('Y-m-d'),
        'gender'        => fake()->randomElement(['male', 'female', 'other']),
        'address'       => fake()->address(),
        'class_id'      => StudentClass::inRandomOrder()->first()->id,
        'status'        => fake()->randomElement(['active', 'inactive', 'graduated']),
    ];
}
```

### Database Seeder

```php
// database/seeders/DatabaseSeeder.php

public function run(): void
{
    // Create classes first
    StudentClass::factory()->count(5)->create();

    // Create students
    Student::factory()->count(100)->create();
}
```

```bash
php artisan db:seed
# or fresh migrate + seed:
php artisan migrate:fresh --seed
```

---

## Testing

### Feature Test: Student CRUD

```bash
php artisan make:test StudentTest
```

```php
// tests/Feature/StudentTest.php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\StudentClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        StudentClass::factory()->create(['id' => 1]);
    }

    public function test_authenticated_user_can_view_students(): void
    {
        $this->actingAs($this->user)
            ->get(route('students.index'))
            ->assertOk()
            ->assertViewIs('students.index');
    }

    public function test_can_create_a_student(): void
    {
        $data = Student::factory()->make()->toArray();

        $this->actingAs($this->user)
            ->post(route('students.store'), $data)
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', ['email' => $data['email']]);
    }

    public function test_student_email_must_be_unique(): void
    {
        $existing = Student::factory()->create();

        $data = Student::factory()->make(['email' => $existing->email])->toArray();

        $this->actingAs($this->user)
            ->post(route('students.store'), $data)
            ->assertSessionHasErrors('email');
    }

    public function test_can_soft_delete_a_student(): void
    {
        $student = Student::factory()->create();

        $this->actingAs($this->user)
            ->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertSoftDeleted('students', ['id' => $student->id]);
    }
}
```

Run tests:

```bash
php artisan test
# or with coverage:
php artisan test --coverage
```

---

## Deployment Checklist

Before going live, make sure to:

- [ ] Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
- [ ] Generate app key: `php artisan key:generate`
- [ ] Run migrations: `php artisan migrate --force`
- [ ] Optimize configuration: `php artisan config:cache`
- [ ] Cache routes: `php artisan route:cache`
- [ ] Cache views: `php artisan view:cache`
- [ ] Set up queue worker (if using jobs): `php artisan queue:work`
- [ ] Set up storage symlink on the server: `php artisan storage:link`
- [ ] Set proper file permissions: `chmod -R 775 storage bootstrap/cache`
- [ ] Set up HTTPS and configure trusted proxies
- [ ] Configure a scheduled task runner (cron): `* * * * * php /path/to/artisan schedule:run`

---

## 📁 Final Project Structure

```
student-management/
├── app/
│   ├── Filters/
│   │   └── StudentFilter.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── StudentController.php
│   │   │   ├── ClassController.php
│   │   │   └── GradeController.php
│   │   └── Requests/
│   │       ├── StoreStudentRequest.php
│   │       └── UpdateStudentRequest.php
│   └── Models/
│       ├── Student.php
│       ├── StudentClass.php
│       └── Grade.php
├── database/
│   ├── factories/
│   │   └── StudentFactory.php
│   ├── migrations/
│   │   ├── xxxx_create_classes_table.php
│   │   ├── xxxx_create_students_table.php
│   │   └── xxxx_create_grades_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── students/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
├── routes/
│   └── web.php
└── tests/
    └── Feature/
        └── StudentTest.php
```

---

> **Built with ❤️ using Laravel 10.x**  
> For questions or contributions, feel free to open an issue or pull request.