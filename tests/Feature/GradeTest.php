<?php

namespace Tests\Feature;

use App\Models\AcademicTerm;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeTest extends TestCase
{
    use RefreshDatabase;

    private function seedGrade(): array
    {
        $user    = User::factory()->create(['student_id' => 'STU-003']);
        $term    = AcademicTerm::create(['label' => '1st Sem', 'school_year' => '2026-2027', 'is_active' => true, 'enrollment_open' => false]);
        $course  = Course::create(['code' => 'MATH21', 'title' => 'Calculus', 'units' => 3, 'department' => 'Math']);
        $section = Section::create(['course_id' => $course->id, 'term_id' => $term->id, 'instructor_name' => 'Dr. X', 'room' => 'R1', 'schedule_days' => ['Mon'], 'schedule_time_start' => '08:00:00', 'schedule_time_end' => '09:00:00', 'max_slots' => 30]);
        $enrollment = Enrollment::create(['user_id' => $user->id, 'section_id' => $section->id, 'term_id' => $term->id, 'status' => 'enrolled']);
        $grade = Grade::create(['enrollment_id' => $enrollment->id, 'midterm' => 1.25, 'finals' => 1.00, 'final_grade' => 1.125, 'remarks' => 'passed', 'released_at' => now()]);

        $this->actingAs($user);
        return [$user, $term, $enrollment, $grade];
    }

    public function test_grades_index_loads(): void
    {
        $this->seedGrade();
        $response = $this->get('/grades');
        $response->assertOk();
    }

    public function test_grades_shows_course_code(): void
    {
        $this->seedGrade();
        $response = $this->get('/grades');
        $response->assertSee('MATH21');
    }

    public function test_grades_show_for_term(): void
    {
        [, $term] = $this->seedGrade();
        $response = $this->get('/grades/' . $term->id);
        $response->assertOk();
        $response->assertSee('MATH21');
    }

    public function test_gwa_calculation(): void
    {
        $user    = User::factory()->create(['student_id' => 'STU-004']);
        $term    = AcademicTerm::create(['label' => '1st Sem', 'school_year' => '2026-2027', 'is_active' => true, 'enrollment_open' => false]);
        $course1 = Course::create(['code' => 'C1', 'title' => 'Course 1', 'units' => 3, 'department' => 'CS']);
        $course2 = Course::create(['code' => 'C2', 'title' => 'Course 2', 'units' => 3, 'department' => 'CS']);

        foreach ([$course1, $course2] as $i => $c) {
            $s = Section::create(['course_id' => $c->id, 'term_id' => $term->id, 'instructor_name' => 'Dr.', 'room' => 'R', 'schedule_days' => ['Mon'], 'schedule_time_start' => '08:00:00', 'schedule_time_end' => '09:00:00', 'max_slots' => 30]);
            $e = Enrollment::create(['user_id' => $user->id, 'section_id' => $s->id, 'term_id' => $term->id, 'status' => 'enrolled']);
            Grade::create(['enrollment_id' => $e->id, 'midterm' => 1.5, 'finals' => 1.5, 'final_grade' => 1.5, 'remarks' => 'passed', 'released_at' => now()]);
        }

        $this->actingAs($user);
        $response = $this->get('/grades');
        $response->assertOk();
        $response->assertSee('1.5000'); // GWA = (1.5*3 + 1.5*3) / 6 = 1.5
    }
}
