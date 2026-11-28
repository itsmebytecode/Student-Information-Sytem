<?php

namespace Tests\Feature;

use App\Models\AcademicTerm;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_schedule_requires_auth(): void
    {
        $this->get('/schedule')->assertRedirect('/login');
    }

    public function test_schedule_timetable_loads(): void
    {
        $user    = User::factory()->create(['student_id' => 'STU-005']);
        $term    = AcademicTerm::create(['label' => '1st Sem', 'school_year' => '2026-2027', 'is_active' => true, 'enrollment_open' => true]);
        $course  = Course::create(['code' => 'CS101', 'title' => 'Intro', 'units' => 3, 'department' => 'CS']);
        $section = Section::create([
            'course_id' => $course->id, 'term_id' => $term->id,
            'instructor_name' => 'Prof.', 'room' => 'RM-1',
            'schedule_days' => ['Mon', 'Wed', 'Fri'],
            'schedule_time_start' => '08:00:00', 'schedule_time_end' => '09:00:00',
            'max_slots' => 30,
        ]);
        Enrollment::create(['user_id' => $user->id, 'section_id' => $section->id, 'term_id' => $term->id, 'status' => 'enrolled']);

        $this->actingAs($user);
        $response = $this->get('/schedule');
        $response->assertOk();
        $response->assertSee('CS101');
        $response->assertSee('Mon');
    }

    public function test_schedule_shows_empty_state_when_no_enrollments(): void
    {
        $user = User::factory()->create(['student_id' => 'STU-006']);
        AcademicTerm::create(['label' => '1st Sem', 'school_year' => '2026-2027', 'is_active' => true, 'enrollment_open' => true]);

        $this->actingAs($user);
        $response = $this->get('/schedule');
        $response->assertOk();
        $response->assertSee('No schedule');
    }
}
