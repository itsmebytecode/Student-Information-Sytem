<?php

namespace Tests\Feature;

use App\Models\AcademicTerm;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    private function createTestData(): array
    {
        $user = User::factory()->create(['student_id' => 'STU-002']);
        $term = AcademicTerm::create([
            'label' => '1st Sem', 'school_year' => '2026-2027',
            'is_active' => true, 'enrollment_open' => true,
        ]);
        $course = Course::create(['code' => 'CS101', 'title' => 'Intro', 'units' => 3, 'department' => 'CS']);
        $section = Section::create([
            'course_id' => $course->id, 'term_id' => $term->id,
            'instructor_name' => 'Dr. Test', 'room' => 'RM-101',
            'schedule_days' => ['Mon', 'Wed'], 'schedule_time_start' => '08:00:00',
            'schedule_time_end' => '09:30:00', 'max_slots' => 40,
        ]);
        $this->actingAs($user);
        return [$user, $term, $course, $section];
    }

    public function test_enrollment_index_loads(): void
    {
        $this->createTestData();
        $response = $this->get('/enrollment');
        $response->assertOk();
    }

    public function test_available_sections_loads(): void
    {
        $this->createTestData();
        $response = $this->get('/enrollment/available');
        $response->assertOk();
        $response->assertSee('CS101');
    }

    public function test_student_can_enroll_in_section(): void
    {
        [$user, $term, $course, $section] = $this->createTestData();

        $response = $this->post('/enrollment', ['section_id' => $section->id]);
        $response->assertRedirect('/enrollment');
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $user->id, 'section_id' => $section->id, 'status' => 'enrolled',
        ]);
    }

    public function test_student_cannot_enroll_duplicate(): void
    {
        [$user, $term, $course, $section] = $this->createTestData();

        Enrollment::create(['user_id' => $user->id, 'section_id' => $section->id, 'term_id' => $term->id, 'status' => 'enrolled']);
        $response = $this->post('/enrollment', ['section_id' => $section->id]);
        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_student_can_drop_course(): void
    {
        [$user, $term, $course, $section] = $this->createTestData();
        $enrollment = Enrollment::create([
            'user_id' => $user->id, 'section_id' => $section->id, 'term_id' => $term->id, 'status' => 'enrolled',
        ]);

        $response = $this->delete('/enrollment/' . $enrollment->id);
        $response->assertRedirect('/enrollment');
        $this->assertDatabaseHas('enrollments', ['id' => $enrollment->id, 'status' => 'dropped']);
    }

    public function test_cannot_drop_when_enrollment_closed(): void
    {
        [$user, $term, $course, $section] = $this->createTestData();
        $term->update(['enrollment_open' => false]);
        $enrollment = Enrollment::create([
            'user_id' => $user->id, 'section_id' => $section->id, 'term_id' => $term->id, 'status' => 'enrolled',
        ]);

        $response = $this->delete('/enrollment/' . $enrollment->id);
        $response->assertSessionHas('error');
    }
}
