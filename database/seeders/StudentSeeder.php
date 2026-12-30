<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /** @var array<int, array{name: string, email: string, phone: string, course: string}> */
    private const array SEED_STUDENTS = [
        ['name' => 'Nimal Perera', 'email' => 'student1@example.com', 'phone' => '0771234500', 'course' => 'Software Engineering'],
        ['name' => 'Fathima Rizna', 'email' => 'student2@example.com', 'phone' => '0771234501', 'course' => 'Information Technology'],
        ['name' => 'Kamal Silva', 'email' => 'student3@example.com', 'phone' => '0771234502', 'course' => 'Business Management'],
        ['name' => 'Ahamed Rifky', 'email' => 'student4@example.com', 'phone' => '0771234503', 'course' => 'Software Engineering'],
        ['name' => 'Kavitha Raj', 'email' => 'student5@example.com', 'phone' => '0771234504', 'course' => 'Information Technology'],
        ['name' => 'Sanduni Fernando', 'email' => 'student6@example.com', 'phone' => '0771234505', 'course' => 'Business Management'],
        ['name' => 'Mohamed Ashfak', 'email' => 'student7@example.com', 'phone' => '0771234506', 'course' => 'Software Engineering'],
        ['name' => 'Tharshika Kumar', 'email' => 'student8@example.com', 'phone' => '0771234507', 'course' => 'Information Technology'],
        ['name' => 'Ruwan Jayasinghe', 'email' => 'student9@example.com', 'phone' => '0771234508', 'course' => 'Business Management'],
        ['name' => 'Safna Nazeer', 'email' => 'student10@example.com', 'phone' => '0771234509', 'course' => 'Software Engineering'],
    ];

    public function run(): void
    {
        foreach (self::SEED_STUDENTS as $student) {
            Student::query()->firstOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'phone' => $student['phone'],
                    'course' => $student['course'],
                ],
            );
        }
    }
}
