<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_collection_returns_json_resources(): void
    {
        $course = $this->createCourse();

        $this->getJson(route('api.courses.index'))
            ->assertOk()
            ->assertJsonPath('data.0.id', $course->id)
            ->assertJsonPath('data.0.fee', '499.50')
            ->assertJsonPath('data.0.is_active', true);
    }

    public function test_valid_payload_creates_course_and_returns_201(): void
    {
        $payload = [
            'name' => 'Postman API Course',
            'description' => 'A course created from Postman.',
            'duration' => 8,
            'fee' => 499.50,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];

        $this->postJson(route('api.courses.store'), $payload)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Postman API Course')
            ->assertJsonPath('data.fee', '499.50')
            ->assertJsonPath('data.is_active', true);

        $this->assertDatabaseHas('courses', [
            'name' => 'Postman API Course',
            'duration' => 8,
            'fee' => 499.50,
        ]);
    }

    public function test_course_detail_returns_json_resource(): void
    {
        $course = $this->createCourse();

        $this->getJson(route('api.courses.show', $course))
            ->assertOk()
            ->assertJsonPath('data.id', $course->id)
            ->assertJsonPath('data.name', 'Postman API Course');
    }

    public function test_valid_payload_updates_course_and_returns_resource(): void
    {
        $course = $this->createCourse();

        $this->putJson(route('api.courses.update', $course), [
            'name' => 'Updated Postman API Course',
            'description' => 'Updated course description.',
            'duration' => 12,
            'fee' => 899.99,
            'difficulty' => 'Hard',
            'is_active' => false,
        ])
            ->assertOk()
            ->assertJsonPath('data.id', $course->id)
            ->assertJsonPath('data.name', 'Updated Postman API Course')
            ->assertJsonPath('data.fee', '899.99')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Updated Postman API Course',
            'duration' => 12,
            'fee' => 899.99,
            'is_active' => false,
        ]);
    }

    public function test_course_delete_removes_record_and_returns_no_content(): void
    {
        $course = $this->createCourse();

        $this->deleteJson(route('api.courses.destroy', $course))
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_invalid_course_payload_returns_validation_errors(): void
    {
        $this->postJson(route('api.courses.store'), [
            'name' => 'Invalid Course',
            'duration' => 0,
            'fee' => -5,
            'difficulty' => 'Expert',
            'is_active' => 'not-a-boolean',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['duration', 'fee', 'difficulty', 'is_active']);

        $this->assertDatabaseMissing('courses', ['name' => 'Invalid Course']);
    }

    public function test_missing_course_returns_not_found(): void
    {
        $this->getJson('/api/courses/999999')
            ->assertNotFound();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createCourse(array $attributes = []): Course
    {
        return Course::create(array_merge([
            'name' => 'Postman API Course',
            'description' => 'A course created for API testing.',
            'duration' => 8,
            'fee' => 499.50,
            'difficulty' => 'Easy',
            'is_active' => true,
        ], $attributes));
    }
}
