<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentSecurityAndValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_blade_escapes_xss_payload_in_student_fields(): void
    {
        $xssPayload = '<script>alert("xss")</script>';

        $student = Student::factory()->create([
            'name' => $xssPayload,
            'course' => '<b>Course</b>',
        ]);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertDontSee($xssPayload, false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<b>Course</b>', false);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertDontSee($xssPayload, false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }

    public function test_search_is_protected_against_sql_injection(): void
    {
        Student::factory()->create(['name' => 'Nimal Perera', 'course' => 'Software Engineering']);
        Student::factory()->create(['name' => 'Kamal Silva', 'course' => 'Information Technology']);

        $response = $this->get(route('students.index', ['search' => "' OR '1'='1"]));

        $response->assertOk()
            ->assertSee('No students found.')
            ->assertDontSee('Nimal Perera')
            ->assertDontSee('Kamal Silva');
    }

    public function test_validation_rejects_invalid_email_and_oversized_phone(): void
    {
        $response = $this->post(route('students.store'), [
            'name' => 'Test User',
            'email' => 'not-an-email',
            'phone' => '077123456789012345',
            'course' => 'IT',
        ]);

        $response->assertSessionHasErrors(['email', 'phone']);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_update_rejects_email_belonging_to_another_student(): void
    {
        $studentA = Student::factory()->create(['email' => 'student.a@example.com']);
        $studentB = Student::factory()->create(['email' => 'student.b@example.com']);

        $response = $this->put(route('students.update', $studentA), [
            'name' => $studentA->name,
            'email' => $studentB->email,
            'phone' => $studentA->phone,
            'course' => $studentA->course,
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseHas('students', [
            'id' => $studentA->id,
            'email' => 'student.a@example.com',
        ]);
    }

    public function test_mass_assignment_ignores_unexpected_attributes(): void
    {
        $this->post(route('students.store'), [
            'id' => 9999,
            'name' => 'Safe Student',
            'email' => 'safe@example.com',
            'phone' => '0770001122',
            'course' => 'Data Science',
            'is_admin' => true,
        ])->assertRedirect(route('students.index'));

        $student = Student::query()->where('email', 'safe@example.com')->firstOrFail();

        $this->assertNotSame(9999, $student->id);
        $this->assertSame('Safe Student', $student->name);
    }

    public function test_non_existent_student_returns_404(): void
    {
        $this->get(route('students.show', 99999))->assertNotFound();
        $this->get(route('students.edit', 99999))->assertNotFound();
        $this->delete(route('students.destroy', 99999))->assertNotFound();
    }

    public function test_pagination_preserves_search_query_string(): void
    {
        Student::factory()->count(7)->create(['course' => 'Software Engineering']);
        Student::factory()->count(3)->create(['course' => 'Business Management']);

        $response = $this->get(route('students.index', ['search' => 'Software', 'page' => 2]));

        $response->assertOk()
            ->assertViewHas('students', fn ($paginator): bool => $paginator->total() === 7 && $paginator->count() === 2)
            ->assertSee('search=Software', false);
    }

    public function test_search_with_no_match_shows_empty_state(): void
    {
        Student::factory()->count(3)->create(['name' => 'Real Student']);

        $this->get(route('students.index', ['search' => 'NonExistentXYZ']))
            ->assertOk()
            ->assertSee('No students found.');
    }

    public function test_empty_database_shows_empty_state(): void
    {
        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('No students found.');
    }
}
