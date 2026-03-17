<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentClass extends Model
{
    /** @use HasFactory<\Database\Factories\StudentClassFactory> */
    use HasFactory;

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
