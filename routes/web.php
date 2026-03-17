<?php

use App\Http\Controllers\ClassController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::resource('students', StudentController::class);
    Route::resource('classes', ClassController::class);
    Route::resource('students.grades', GradeController::class)->shallow()->except(['index', 'show']);
});

require __DIR__.'/settings.php';
