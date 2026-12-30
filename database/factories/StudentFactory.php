<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /** @var array<int, string> */
    private const array COURSES = [
        'Software Engineering',
        'Information Technology',
        'Business Management',
        'Computer Science',
        'Data Science',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('07########'),
            'course' => fake()->randomElement(self::COURSES),
        ];
    }
}
