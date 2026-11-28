<?php

namespace Tests\Feature;

use App\Models\AcademicTerm;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Section;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranscriptTest extends TestCase
{
    use RefreshDatabase;

    public function test_transcript_requires_auth(): void
    {
        $this->get('/transcript')->assertRedirect('/login');
    }

    public function test_transcript_loads_for_student(): void
    {
        $user = User::factory()->create(['student_id' => 'STU-007']);
        StudentProfile::create(['user_id' => $user->id, 'year_level' => 1, 'program' => 'BSCS', 'section' => 'A']);
        $term    = AcademicTerm::create(['label' => '1st Sem', 'school_year' => '2026-2027', 'is_active' => false, 'enrollment_open' => false]);
        $course  = Course::create(['code' => 'CS101', 'title' => 'Intro', 'units' => 3, 'department' => 'CS']);
        $section = Section::create(['course_id' => $course->id, 'term_id' => $term->id, 'instructor_name' => 'Dr.', 'room' => 'R', 'schedule_days' => ['Mon'], 'schedule_time_start' => '08:00:00', 'schedule_time_end' => '09:00:00', 'max_slots' => 30]);
        $enrollment = Enrollment::create(['user_id' => $user->id, 'section_id' => $section->id, 'term_id' => $term->id, 'status' => 'enrolled']);
        Grade::create(['enrollment_id' => $enrollment->id, 'midterm' => 1.5, 'finals' => 1.25, 'final_grade' => 1.375, 'remarks' => 'passed', 'released_at' => now()]);

        $this->actingAs($user);
        $response = $this->get('/transcript');
        $response->assertOk();
        $response->assertSee($user->name);
        $response->assertSee('CS101');
        $response->assertSee('1.3750'); // GWA shown
    }

    public function test_transcript_shows_cumulative_gwa(): void
    {
        $user    = User::factory()->create(['student_id' => 'STU-008']);
        $term    = AcademicTerm::create(['label' => '1st Sem', 'school_year' => '2026-2027', 'is_active' => false, 'enrollment_open' => false]);
        $course  = Course::create(['code' => 'C1', 'title' => 'C1', 'units' => 3, 'department' => 'CS']);
        $section = Section::create(['course_id' => $course->id, 'term_id' => $term->id, 'instructor_name' => 'D', 'room' => 'R', 'schedule_days' => ['Mon'], 'schedule_time_start' => '08:00:00', 'schedule_time_end' => '09:00:00', 'max_slots' => 30]);
        $enr     = Enrollment::create(['user_id' => $user->id, 'section_id' => $section->id, 'term_id' => $term->id, 'status' => 'enrolled']);
        Grade::create(['enrollment_id' => $enr->id, 'midterm' => 1.0, 'finals' => 1.0, 'final_grade' => 1.0, 'remarks' => 'passed', 'released_at' => now()]);

        $this->actingAs($user);
        $response = $this->get('/transcript');
        $response->assertOk();
        $response->assertSee('Cumulative GWA');
        $response->assertSee('1.0000');
    }
}
