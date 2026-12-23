<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentMvcTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_create_and_list_work_via_resource_routes(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post('/students', [
            'name' => 'Hari Sharma',
            'email' => 'hari@example.com',
            'phone' => '9876543210',
            'address' => 'Kathmandu',
            'date_of_birth' => '2005-02-15',
        ]);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success', 'Student Hari Sharma created successfully!');
        $this->assertDatabaseHas('students', [
            'email' => 'hari@example.com',
            'phone' => '9876543210',
        ]);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('student-table-body')
            ->assertSee('studentShowUrlTemplate');

        $this->getJson(route('students.search'))
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Hari Sharma')
            ->assertJsonPath('data.0.email', 'hari@example.com');
    }

    public function test_student_detail_and_update_use_route_model_binding(): void
    {
        $this->actingAs(User::factory()->create());

        $student = Student::create([
            'name' => 'Sita Rai',
            'email' => 'sita@example.com',
            'phone' => '9800000000',
            'address' => 'Pokhara',
            'date_of_birth' => '2004-05-10',
        ]);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Sita Rai')
            ->assertSee('Pokhara');

        $this->put(route('students.update', $student), [
            'name' => 'Sita Gurung',
            'email' => 'sita.updated@example.com',
            'phone' => '9800000001',
            'address' => 'Lalitpur',
            'date_of_birth' => '2004-05-10',
        ])
            ->assertRedirect(route('students.show', $student));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Sita Gurung',
            'email' => 'sita.updated@example.com',
        ]);
    }

    public function test_student_validation_errors_are_displayed(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->followingRedirects()
            ->from(route('students.create'))
            ->post(route('students.store'), []);

        $response
            ->assertOk()
            ->assertSee('Please fix the following errors:')
            ->assertSee('The name field is required.');
    }

    public function test_student_can_be_deleted(): void
    {
        $this->actingAs(User::factory()->create());

        $student = Student::create([
            'name' => 'Ram Thapa',
            'email' => 'ram@example.com',
            'phone' => '9811111111',
        ]);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('success', 'Student deleted successfully!');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_search_paginates_students_in_id_order_and_returns_page_urls(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (range(1, 7) as $studentNumber) {
            Student::create([
                'name' => "Student {$studentNumber}",
                'email' => "student{$studentNumber}@example.com",
                'phone' => "980000000{$studentNumber}",
            ]);
        }

        $firstPageResponse = $this->getJson(route('students.search', ['page' => 1]));

        $firstPageResponse
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('per_page', 6)
            ->assertJsonCount(6, 'data')
            ->assertJsonPath('prev_page_url', null)
            ->assertJsonPath('next_page_url', route('students.search', ['page' => 2]));
        $this->assertSame([1, 2, 3, 4, 5, 6], array_column($firstPageResponse->json('data'), 'id'));
        $this->assertSame(['id', 'name', 'email', 'phone'], array_keys($firstPageResponse->json('data.0')));

        $this->getJson(route('students.search', ['page' => 2]))
            ->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', 7)
            ->assertJsonPath('prev_page_url', route('students.search', ['page' => 1]))
            ->assertJsonPath('next_page_url', null);
    }
}
