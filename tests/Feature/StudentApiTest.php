<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_list_returns_json_resources(): void
    {
        $student = $this->createStudent();

        $this->getJson(route('students.index'))
            ->assertOk()
            ->assertJsonPath('data.0.id', $student->id)
            ->assertJsonPath('data.0.email', 'anita@example.com');
    }

    public function test_valid_payload_creates_student_and_returns_201(): void
    {
        $payload = [
            'name' => 'Kiran Rai',
            'email' => 'kiran@example.com',
            'phone' => '9800000000',
            'address' => 'Pokhara',
            'date_of_birth' => '2001-04-12',
        ];

        $this->postJson(route('students.store'), $payload)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Kiran Rai')
            ->assertJsonPath('data.email', 'kiran@example.com');

        $this->assertDatabaseHas('students', [
            'email' => 'kiran@example.com',
            'phone' => '9800000000',
        ]);
    }

    public function test_student_detail_returns_json_resource(): void
    {
        $student = $this->createStudent();

        $this->getJson(route('students.show', $student))
            ->assertOk()
            ->assertJsonPath('data.id', $student->id)
            ->assertJsonPath('data.name', 'Anita Sharma');
    }

    public function test_valid_payload_updates_student_and_returns_resource(): void
    {
        $student = $this->createStudent();

        $this->putJson(route('students.update', $student), [
            'name' => 'Anita Gurung',
            'email' => 'anita.gurung@example.com',
            'phone' => '9811111111',
            'address' => 'Lalitpur',
            'date_of_birth' => '2000-03-05',
        ])
            ->assertOk()
            ->assertJsonPath('data.id', $student->id)
            ->assertJsonPath('data.name', 'Anita Gurung');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'anita.gurung@example.com',
            'phone' => '9811111111',
        ]);
    }

    public function test_patch_updates_student_and_returns_resource(): void
    {
        $student = $this->createStudent();

        $this->patchJson(route('students.update', $student), [
            'name' => 'Anita Gurung',
            'email' => 'anita.gurung@example.com',
            'phone' => '9811111111',
            'address' => 'Lalitpur',
            'date_of_birth' => '2000-03-05',
        ])
            ->assertOk()
            ->assertJsonPath('data.id', $student->id)
            ->assertJsonPath('data.name', 'Anita Gurung');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'email' => 'anita.gurung@example.com',
            'phone' => '9811111111',
        ]);
    }

    public function test_student_delete_removes_record_and_returns_no_content(): void
    {
        $student = $this->createStudent();

        $this->deleteJson(route('students.destroy', $student))
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_creation_rejects_missing_required_fields(): void
    {
        $this->postJson(route('students.store'), [])
            ->assertUnprocessable()
            ->assertJsonPath('errors.name.0', 'The name field is required.')
            ->assertJsonPath('errors.email.0', 'The email field is required.')
            ->assertJsonPath('errors.phone.0', 'The phone field is required.');
    }

    public function test_user_endpoint_rejects_unauthenticated_requests(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
    }

    public function test_authenticated_user_endpoint_returns_the_current_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('id', $user->id);
    }

    private function createStudent(): Student
    {
        return Student::create([
            'name' => 'Anita Sharma',
            'email' => 'anita@example.com',
            'phone' => '9800000000',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-03-05',
        ]);
    }
}
