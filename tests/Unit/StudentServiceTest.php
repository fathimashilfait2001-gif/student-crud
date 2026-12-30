<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Data\Student\StudentData;
use App\Models\Student;
use App\Services\StudentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentServiceTest extends TestCase
{
    use RefreshDatabase;

    private StudentService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new StudentService;
    }

    public function test_create_update_and_delete_student(): void
    {
        $created = $this->service->create(new StudentData(
            name: 'Kamal Silva',
            email: 'kamal@example.com',
            phone: '0771234502',
            course: 'Business Management',
        ));

        $this->assertDatabaseHas('students', ['id' => $created->id, 'email' => 'kamal@example.com']);

        $updated = $this->service->update($created, new StudentData(
            name: 'Kamal Perera',
            email: 'kamal@example.com',
            phone: '0779999999',
            course: 'Data Science',
        ));

        $this->assertSame('Kamal Perera', $updated->name);
        $this->assertSame('Data Science', $updated->course);

        $this->service->delete($updated);

        $this->assertDatabaseMissing('students', ['id' => $created->id]);
    }

    public function test_paginate_filters_with_trimmed_search_term(): void
    {
        Student::factory()->create(['name' => 'Sanduni Fernando', 'course' => 'IT']);
        Student::factory()->create(['name' => 'Ruwan Jayasinghe', 'course' => 'Business']);

        $results = $this->service->paginate('  Sanduni  ', 5);

        $this->assertSame(1, $results->total());
        $this->assertSame('Sanduni Fernando', $results->items()[0]->name);
    }
}
