<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\StudentClass;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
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
            'class_id'      => StudentClass::factory(),
            'status'        => fake()->randomElement(['active', 'inactive', 'graduated']),
        ];
    }
}
