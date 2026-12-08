<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_requires_authentication(): void
    {
        $this->getJson('/api/programs')->assertUnauthorized();
        $this->getJson('/api/students')->assertUnauthorized();
        $this->getJson('/api/courses')->assertUnauthorized();
        $this->getJson('/api/grades')->assertUnauthorized();
    }

    public function test_all_api_crud_operations_work(): void
    {
        Sanctum::actingAs(User::factory()->create());

        // PROGRAMS
        $program = $this->postJson('/api/programs', [
            'name' => 'Engenharia Informática',
            'acronym' => 'EI'
        ])->assertCreated()
          ->json();

        $programId = $program['id'];

        $this->getJson('/api/programs')
            ->assertOk();

        $this->getJson("/api/programs/$programId")
            ->assertOk();

        $this->putJson("/api/programs/$programId", [
            'name' => 'Engenharia Informática Atualizada',
            'acronym' => 'EIA'
        ])->assertOk();

        // STUDENTS
        $student = $this->postJson('/api/students', [
            'name' => 'João Silva',
            'number' => '2026001',
            'email' => 'joao@example.com',
            'program_id' => $programId
        ])->assertCreated()
          ->json();

        $studentId = $student['id'];

        $this->assertNotEmpty($student['program']);

        $this->getJson('/api/students')->assertOk();
        $this->getJson("/api/students/$studentId")->assertOk();

        $this->putJson("/api/students/$studentId", [
            'name' => 'João Silva Atualizado',
            'number' => '2026001',
            'email' => 'joao@example.com',
            'program_id' => $programId
        ])->assertOk();

        // COURSES
        $course = $this->postJson('/api/courses', [
            'name' => 'Programação Web',
            'program_id' => $programId
        ])->assertCreated()
          ->json();

        $courseId = $course['id'];

        $this->assertNotEmpty($course['program']);

        $this->getJson('/api/courses')->assertOk();
        $this->getJson("/api/courses/$courseId")->assertOk();

        $this->putJson("/api/courses/$courseId", [
            'name' => 'Programação Web Avançada',
            'program_id' => $programId
        ])->assertOk();

        // GRADES
        $grade = $this->postJson('/api/grades', [
            'student_id' => $studentId,
            'course_id' => $courseId,
            'grade' => 16
        ])->assertCreated()
          ->json();

        $gradeId = $grade['id'];

        $this->assertNotEmpty($grade['student']);
        $this->assertNotEmpty($grade['course']['program']);

        $this->getJson('/api/grades')->assertOk();
        $this->getJson("/api/grades/$gradeId")->assertOk();

        $this->putJson("/api/grades/$gradeId", [
            'student_id' => $studentId,
            'course_id' => $courseId,
            'grade' => 18
        ])->assertOk();

        // VALIDATION
        $this->postJson('/api/grades', [
            'student_id' => $studentId,
            'course_id' => $courseId,
            'grade' => 21
        ])->assertUnprocessable();

        // NOT FOUND
        $this->getJson('/api/programs/999999')->assertNotFound();
        $this->getJson('/api/students/999999')->assertNotFound();
        $this->getJson('/api/courses/999999')->assertNotFound();
        $this->getJson('/api/grades/999999')->assertNotFound();

        // DELETE (ordem inversa das relações)
        $this->deleteJson("/api/grades/$gradeId")->assertNoContent();
        $this->deleteJson("/api/students/$studentId")->assertNoContent();
        $this->deleteJson("/api/courses/$courseId")->assertNoContent();
        $this->deleteJson("/api/programs/$programId")->assertNoContent();
    }
}
