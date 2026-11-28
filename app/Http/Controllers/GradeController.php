<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use App\Models\Enrollment;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $terms = AcademicTerm::whereHas('enrollments', fn($q) => $q->where('user_id', $user->id))
            ->orderByDesc('school_year')
            ->orderByDesc('label')
            ->get();

        $activeTerm = AcademicTerm::where('is_active', true)->first();
        $selectedTermId = $request->get('term', $activeTerm?->id ?? $terms->first()?->id);

        $allEnrollments = Enrollment::with(['section.course', 'grade'])
            ->where('user_id', $user->id)
            ->get()
            ->groupBy('term_id');

        $gradesByTerm = [];
        foreach ($terms as $term) {
            $enrollments = $allEnrollments->get($term->id, collect());

            $released = $enrollments->filter(fn($e) => $e->grade && $e->grade->released_at && $e->grade->final_grade !== null);
            $termUnits = $released->sum(fn($e) => $e->section->course->units ?? 0);
            $termWeighted = $released->sum(fn($e) => ($e->grade->final_grade ?? 0) * ($e->section->course->units ?? 0));
            $termGwa = $termUnits > 0 ? $termWeighted / $termUnits : null;

            $gradesByTerm[$term->id] = [
                'term'        => $term,
                'enrollments' => $enrollments,
                'gwa'         => $termGwa,
            ];
        }

        // Cumulative GWA across all terms
        $allReleased = collect($gradesByTerm)->flatMap(fn($t) => $t['enrollments'])
            ->filter(fn($e) => $e->grade && $e->grade->released_at && $e->grade->final_grade !== null);
        $cumUnits    = $allReleased->sum(fn($e) => $e->section->course->units ?? 0);
        $cumWeighted = $allReleased->sum(fn($e) => ($e->grade->final_grade ?? 0) * ($e->section->course->units ?? 0));
        $cumulativeGwa = $cumUnits > 0 ? $cumWeighted / $cumUnits : null;

        return view('grades.index', compact('terms', 'gradesByTerm', 'selectedTermId', 'cumulativeGwa'));
    }

    public function show(Request $request, AcademicTerm $term): View
    {
        $user = $request->user();
        $enrollments = Enrollment::with(['section.course', 'grade'])
            ->where('user_id', $user->id)
            ->where('term_id', $term->id)
            ->get();

        $released = $enrollments->filter(fn($e) => $e->grade && $e->grade->released_at && $e->grade->final_grade !== null);
        $termUnits = $released->sum(fn($e) => $e->section->course->units ?? 0);
        $termWeighted = $released->sum(fn($e) => ($e->grade->final_grade ?? 0) * ($e->section->course->units ?? 0));
        $termGwa = $termUnits > 0 ? $termWeighted / $termUnits : null;

        return view('grades.show', compact('term', 'enrollments', 'termGwa'));
    }
}
