<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TranscriptController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('profile');

        $terms = AcademicTerm::whereHas('enrollments', fn($q) => $q->where('user_id', $user->id))
            ->orderBy('school_year')
            ->orderBy('label')
            ->get();

        $allEnrollments = Enrollment::with(['section.course', 'grade'])
            ->where('user_id', $user->id)
            ->get()
            ->groupBy('term_id');

        $termData = [];
        $cumUnits    = 0;
        $cumWeighted = 0.0;

        foreach ($terms as $term) {
            $enrollments = $allEnrollments->get($term->id, collect());

            $released = $enrollments->filter(fn($e) => $e->grade && $e->grade->released_at && $e->grade->final_grade !== null);
            $units    = $released->sum(fn($e) => $e->section->course->units ?? 0);
            $weighted = $released->sum(fn($e) => ($e->grade->final_grade ?? 0) * ($e->section->course->units ?? 0));
            $gwa      = $units > 0 ? $weighted / $units : null;

            $cumUnits    += $units;
            $cumWeighted += $weighted;

            $termData[] = compact('term', 'enrollments', 'gwa');
        }

        $cumulativeGwa = $cumUnits > 0 ? $cumWeighted / $cumUnits : null;

        return view('transcript.index', compact('user', 'terms', 'termData', 'cumulativeGwa'));
    }
}
