<?php

namespace Database\Seeders;

use App\Models\AcademicTerm;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\FeeSchedule;
use App\Models\Grade;
use App\Models\PaymentRecord;
use App\Models\Section;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // ── 1. Active term ────────────────────────────────────────────────────
        $term = AcademicTerm::create([
            'label'           => '1st Semester',
            'school_year'     => '2026-2027',
            'is_active'       => true,
            'enrollment_open' => true,
        ]);

        // ── 2. Courses ────────────────────────────────────────────────────────
        $courses = collect([
            ['CS101',  'Introduction to Computing',          3, 'Computer Science', 'Fundamentals of computer systems and programming.'],
            ['CS102',  'Computer Programming 1',             3, 'Computer Science', 'Introduction to programming using C++.'],
            ['CS201',  'Data Structures and Algorithms',     3, 'Computer Science', 'Linear and non-linear data structures.'],
            ['CS202',  'Object-Oriented Programming',        3, 'Computer Science', 'OOP concepts using Java.'],
            ['CS301',  'Database Management Systems',        3, 'Computer Science', 'Relational databases and SQL.'],
            ['MATH21', 'Differential Calculus',              3, 'Mathematics',       'Limits, derivatives and their applications.'],
            ['MATH22', 'Integral Calculus',                  3, 'Mathematics',       'Integration techniques and applications.'],
            ['MATH11', 'College Algebra',                    3, 'Mathematics',       'Algebraic structures and equations.'],
            ['ENG11',  'College English',                    3, 'English',           'Academic reading and writing.'],
            ['ENG12',  'Technical Writing',                  3, 'English',           'Writing for professional and technical contexts.'],
            ['FIL11',  'Komunikasyon sa Filipino',           3, 'Filipino',          'Academic communication in Filipino.'],
            ['PE1',    'Physical Education 1',               2, 'Physical Education','Movement competency and fitness.'],
            ['PE2',    'Physical Education 2',               2, 'Physical Education','Team sports and activities.'],
            ['NSTP1',  'National Service Training Program 1',3, 'NSTP',             'Civic welfare and community service.'],
            ['GEC01',  'Understanding the Self',             3, 'General Education', 'Self-discovery and development.'],
        ])->map(fn($c) => Course::create([
            'code' => $c[0], 'title' => $c[1], 'units' => $c[2], 'department' => $c[3], 'description' => $c[4],
        ]));

        // ── 3. Sections ───────────────────────────────────────────────────────
        $schedules = [
            [['Mon', 'Wed', 'Fri'], '07:30:00', '08:30:00'],
            [['Mon', 'Wed', 'Fri'], '08:30:00', '09:30:00'],
            [['Tue', 'Thu'],        '09:00:00', '10:30:00'],
            [['Tue', 'Thu'],        '10:30:00', '12:00:00'],
            [['Mon', 'Wed', 'Fri'], '10:30:00', '11:30:00'],
            [['Mon', 'Wed', 'Fri'], '13:00:00', '14:00:00'],
            [['Tue', 'Thu'],        '13:00:00', '14:30:00'],
            [['Mon', 'Wed', 'Fri'], '14:00:00', '15:00:00'],
            [['Wed'],               '15:00:00', '17:00:00'],
            [['Tue', 'Thu'],        '15:00:00', '16:30:00'],
            [['Mon', 'Wed', 'Fri'], '11:30:00', '12:30:00'],
            [['Tue', 'Thu'],        '07:30:00', '09:00:00'],
            [['Mon', 'Wed', 'Fri'], '15:30:00', '16:30:00'],
            [['Sat'],               '08:00:00', '11:00:00'],
            [['Mon', 'Wed'],        '16:00:00', '17:30:00'],
        ];

        $rooms = ['GLE-301', 'SCI-204', 'HUM-105', 'HUM-203', 'GYM-A', 'CS-Lab1', 'CS-Lab2', 'MATH-201', 'ENG-102', 'FIL-103'];
        $instructors = [
            'Dr. Maria Santos', 'Prof. Juan dela Cruz', 'Dr. Ana Reyes', 'Prof. Carlo Bautista',
            'Dr. Liza Fernandez', 'Prof. Mark Villanueva', 'Dr. Rosa Cruz', 'Prof. Jose Garcia',
        ];

        $sections = [];
        foreach ($courses as $i => $course) {
            $sched = $schedules[$i % count($schedules)];
            $sections[] = Section::create([
                'course_id'           => $course->id,
                'term_id'             => $term->id,
                'instructor_name'     => $instructors[$i % count($instructors)],
                'room'                => $rooms[$i % count($rooms)],
                'schedule_days'       => $sched[0],
                'schedule_time_start' => $sched[1],
                'schedule_time_end'   => $sched[2],
                'max_slots'           => 40,
            ]);
        }

        // ── 4. Demo student user ──────────────────────────────────────────────
        $user = User::firstOrCreate(
            ['student_id' => '20260001'],
            [
                'name'     => 'Test User',
                'email'    => 'test@example.com',
                'password' => Hash::make('password'),
            ]
        );

        // Student profile
        StudentProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'year_level'       => 1,
                'program'          => 'BSCS',
                'section'          => 'A',
                'address'          => '123 Mabini St., Manila',
                'contact_number'   => '09171234567',
                'guardian_name'    => 'Maria User',
                'guardian_contact' => '09181234567',
            ]
        );

        // 3 enrollments + 3 grades
        for ($j = 0; $j < 3; $j++) {
            $enrollment = Enrollment::create([
                'user_id'    => $user->id,
                'section_id' => $sections[$j]->id,
                'term_id'    => $term->id,
                'status'     => 'enrolled',
            ]);

            Grade::create([
                'enrollment_id' => $enrollment->id,
                'midterm'       => [1.25, 1.50, 1.75][$j],
                'finals'        => [1.00, 1.25, 1.50][$j],
                'final_grade'   => [1.125, 1.375, 1.625][$j],
                'remarks'       => 'passed',
                'released_at'   => now()->subDays(7 - $j),
            ]);
        }

        // 1 payment record
        PaymentRecord::create([
            'user_id'        => $user->id,
            'term_id'        => $term->id,
            'reference_no'   => 'PAY-2026-00001',
            'amount'         => 15000.00,
            'payment_method' => 'Cash',
            'paid_at'        => now()->subDays(30),
            'remarks'        => 'Partial tuition payment',
        ]);

        // ── 5. Fee schedule ───────────────────────────────────────────────────
        FeeSchedule::create([
            'term_id'      => $term->id,
            'program'      => 'BSCS',
            'year_level'   => 1,
            'total_amount' => 45000.00,
        ]);

        // ── 6. Announcements ─────────────────────────────────────────────────
        $announcements = [
            [
                'title'        => 'Final Exam Schedule Posted',
                'body'         => "The final examination schedule for A.Y. 2026–2027, 1st Semester is now available. Please check the Registrar's Office notice board or your student portal for details. All students are required to present their exam permit during examinations.",
                'category'     => 'academic',
                'audience'     => 'all',
                'published_at' => now()->subDays(2),
                'is_pinned'    => true,
            ],
            [
                'title'        => 'Holiday: Bonifacio Day — No Classes',
                'body'         => "In observance of Bonifacio Day, there will be no classes on November 30. All deadlines falling on this date are automatically moved to the next working day.",
                'category'     => 'general',
                'audience'     => 'all',
                'published_at' => now()->subDays(5),
                'is_pinned'    => false,
            ],
            [
                'title'        => 'Tuition Fee Deadline Extended',
                'body'         => "The deadline for the payment of tuition fees for the 1st Semester, A.Y. 2026–2027 has been extended to December 15, 2026. Students with outstanding balances are advised to settle their accounts at the Cashier's Office.",
                'category'     => 'financial',
                'audience'     => 'all',
                'published_at' => now()->subDays(3),
                'is_pinned'    => true,
            ],
            [
                'title'        => 'Scholarship Application Open',
                'body'         => "Students who qualify for academic scholarships may submit their applications at the Student Affairs Office. Required documents include a certified copy of grades, certificate of good moral character, and proof of financial need. Deadline: December 10.",
                'category'     => 'academic',
                'audience'     => 'all',
                'published_at' => now()->subDays(7),
                'is_pinned'    => false,
            ],
            [
                'title'        => '⚠ Emergency: Library System Maintenance',
                'body'         => "The online library portal will be unavailable this Saturday from 12:00 AM to 6:00 AM for scheduled maintenance. Please download any needed materials beforehand.",
                'category'     => 'emergency',
                'audience'     => 'all',
                'published_at' => now()->subDays(1),
                'expires_at'   => now()->addDays(7),
                'is_pinned'    => false,
            ],
        ];

        foreach ($announcements as $ann) {
            Announcement::create($ann + ['expires_at' => null]);
        }
    }
}
