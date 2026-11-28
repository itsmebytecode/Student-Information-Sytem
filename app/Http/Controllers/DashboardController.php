<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use App\Models\Announcement;
use App\Models\Enrollment;
use App\Models\FeeSchedule;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('profile');
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        // Current enrollments
        $enrollments = $activeTerm
            ? Enrollment::with(['section.course', 'grade'])
                ->where('user_id', $user->id)
                ->where('term_id', $activeTerm->id)
                ->where('status', 'enrolled')
                ->get()
            : collect();

        $enrolledUnits = $enrollments->sum(fn($e) => $e->section->course->units ?? 0);

        // Current GWA from released grades this term
        $releasedGrades = $enrollments
            ->filter(fn($e) => $e->grade && $e->grade->released_at && $e->grade->final_grade !== null);

        $gwa = null;
        if ($releasedGrades->isNotEmpty()) {
            $totalUnits   = $releasedGrades->sum(fn($e) => $e->section->course->units);
            $totalWeighted = $releasedGrades->sum(fn($e) => $e->grade->final_grade * $e->section->course->units);
            $gwa = $totalUnits > 0 ? $totalWeighted / $totalUnits : null;
        }

        // Account balance
        $feeSchedule = $activeTerm && $user->profile
            ? FeeSchedule::where('term_id', $activeTerm->id)
                ->where('program', $user->profile->program)
                ->where('year_level', $user->profile->year_level)
                ->first()
            : null;

        $totalPaid = $activeTerm
            ? $user->paymentRecords()->where('term_id', $activeTerm->id)->sum('amount')
            : 0;

        $balance = $feeSchedule ? max(0, $feeSchedule->total_amount - $totalPaid) : null;

        // Today's schedule (day abbreviation)
        $dayMap = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $today = $dayMap[now()->dayOfWeek];
        $todayClasses = $enrollments->filter(function ($e) use ($today) {
            return in_array($today, $e->section->schedule_days ?? []);
        });

        // Latest announcements
        $announcements = Announcement::active()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        // Recent grades (last 3 released)
        $recentGrades = Grade::whereHas('enrollment', fn($q) => $q->where('user_id', $user->id))
            ->with(['enrollment.section.course'])
            ->whereNotNull('released_at')
            ->latest('released_at')
            ->limit(3)
            ->get();

        return view('dashboard', compact(
            'user', 'activeTerm', 'enrollments', 'enrolledUnits',
            'gwa', 'balance', 'todayClasses', 'announcements', 'recentGrades'
        ));
    }
}
