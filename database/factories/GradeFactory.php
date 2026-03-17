<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grade>
 */
class GradeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subjects = ['Mathematics', 'Science', 'English', 'History', 'Geography', 'Physics', 'Chemistry', 'Biology'];

        return [
            'student_id' => Student::factory(),
            'subject'    => fake()->randomElement($subjects),
            'score'      => fake()->randomFloat(2, 40, 100),
            'semester'   => fake()->randomElement(['1st', '2nd']),
            'year'       => fake()->numberBetween(2020, 2026),
        ];
    }
}
