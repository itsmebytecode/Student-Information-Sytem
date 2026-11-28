<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $user       = $request->user();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        $enrollments = $activeTerm
            ? Enrollment::with(['section.course'])
                ->where('user_id', $user->id)
                ->where('term_id', $activeTerm->id)
                ->where('status', 'enrolled')
                ->get()
            : collect();

        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        // Build pivot: day => list of enrollments that day
        $pivot = [];
        foreach ($days as $day) {
            $pivot[$day] = $enrollments->filter(fn($e) => in_array($day, $e->section->schedule_days ?? []));
        }

        // Time slots 07:00–20:00 in 30-min bands
        $timeSlots = [];
        for ($h = 7; $h < 20; $h++) {
            $timeSlots[] = sprintf('%02d:00', $h);
            $timeSlots[] = sprintf('%02d:30', $h);
        }

        return view('schedule.index', compact('enrollments', 'activeTerm', 'pivot', 'days', 'timeSlots'));
    }
}
