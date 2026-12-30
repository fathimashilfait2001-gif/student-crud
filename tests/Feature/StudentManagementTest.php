<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_index_displays_paginated_students(): void
    {
        Student::factory()->count(7)->create();

        $response = $this->get(route('students.index'));

        $response->assertOk()
            ->assertViewIs('students.index')
            ->assertViewHas('students', fn ($paginator): bool => $paginator->count() === 5 && $paginator->total() === 7);
    }

    public function test_students_index_filters_by_name_or_course(): void
    {
        Student::factory()->create(['name' => 'Amaya Perera', 'course' => 'Software Engineering']);
        Student::factory()->create(['name' => 'Kasun Silva', 'course' => 'Business Management']);

        $this->get(route('students.index', ['search' => 'Amaya']))
            ->assertOk()
            ->assertSee('Amaya Perera')
            ->assertDontSee('Kasun Silva');

        $this->get(route('students.index', ['search' => 'Business']))
            ->assertOk()
            ->assertSee('Kasun Silva')
            ->assertDontSee('Amaya Perera');
    }

    public function test_can_view_create_student_form(): void
    {
        $this->get(route('students.create'))
            ->assertOk()
            ->assertViewIs('students.create');
    }

    public function test_can_store_a_new_student(): void
    {
        $payload = [
            'name' => 'Nimal Perera',
            'email' => 'nimal@example.com',
            'phone' => '0771234567',
            'course' => 'Software Engineering',
        ];

        $response = $this->post(route('students.store'), $payload);

        $response->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student added successfully.');

        $this->assertDatabaseHas('students', $payload);
    }

    public function test_store_validates_required_fields_and_unique_email(): void
    {
        Student::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post(route('students.store'), [
            'name' => '',
            'email' => 'existing@example.com',
            'phone' => '',
            'course' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'course']);
    }

    public function test_can_view_student_details(): void
    {
        $student = Student::factory()->create();

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertViewIs('students.show')
            ->assertSee($student->name)
            ->assertSee($student->email);
    }

    public function test_can_view_edit_student_form(): void
    {
        $student = Student::factory()->create();

        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertViewIs('students.edit')
            ->assertSee($student->name);
    }

    public function test_can_update_student_keeping_same_email(): void
    {
        $student = Student::factory()->create([
            'name' => 'Old Name',
            'email' => 'same@example.com',
        ]);

        $payload = [
            'name' => 'Updated Name',
            'email' => 'same@example.com',
            'phone' => '0719876543',
            'course' => 'Computer Science',
        ];

        $response = $this->put(route('students.update', $student), $payload);

        $response->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student updated successfully.');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            ...$payload,
        ]);
    }

    public function test_can_delete_student(): void
    {
        $student = Student::factory()->create();

        $response = $this->delete(route('students.destroy', $student));

        $response->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student deleted successfully.');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
