<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use App\Models\Enrollment;
use App\Models\Section;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $user       = $request->user();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        $enrollments = $activeTerm
            ? Enrollment::with(['section.course', 'grade'])
                ->where('user_id', $user->id)
                ->where('term_id', $activeTerm->id)
                ->where('status', 'enrolled')
                ->get()
            : collect();

        $totalUnits = $enrollments->sum(fn($e) => $e->section->course->units ?? 0);

        return view('enrollment.index', compact('enrollments', 'activeTerm', 'totalUnits'));
    }

    public function available(Request $request): View
    {
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        $sections = $activeTerm
            ? Section::with(['course', 'enrollments'])
                ->where('term_id', $activeTerm->id)
                ->get()
                ->map(function (Section $section) {
                    $section->enrolled_count_val  = $section->enrollments->where('status', 'enrolled')->count();
                    $section->available_slots_val = max(0, $section->max_slots - $section->enrolled_count_val);
                    return $section;
                })
            : collect();

        $user = $request->user();
        $enrolledSectionIds = $activeTerm
            ? $user->enrollments()
                ->where('term_id', $activeTerm->id)
                ->where('status', 'enrolled')
                ->pluck('section_id')
                ->toArray()
            : [];

        return view('enrollment.available', compact('sections', 'activeTerm', 'enrolledSectionIds'));
    }

    public function store(Request $request): RedirectResponse
    {
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if (! $activeTerm || ! $activeTerm->enrollment_open) {
            return back()->with('error', 'Enrollment is not currently open.');
        }

        $request->validate(['section_id' => ['required', 'exists:sections,id']]);
        $user = $request->user();

        $outcome = DB::transaction(function () use ($request, $user, $activeTerm) {
            $section = Section::with('course')->lockForUpdate()->findOrFail($request->section_id);

            if ($section->term_id !== $activeTerm->id) {
                return ['error' => 'Invalid section for the current term.'];
            }

            $existing = Enrollment::where('user_id', $user->id)
                ->where('section_id', $section->id)
                ->first();

            if ($existing && $existing->status === 'enrolled') {
                return ['error' => 'You are already enrolled in this section.'];
            }

            $enrolledCount = Enrollment::where('section_id', $section->id)
                ->where('status', 'enrolled')
                ->count();

            if ($enrolledCount >= $section->max_slots) {
                return ['error' => 'This section is already full.'];
            }

            if ($existing) {
                $existing->update(['status' => 'enrolled', 'term_id' => $activeTerm->id]);
            } else {
                Enrollment::create([
                    'user_id'    => $user->id,
                    'section_id' => $section->id,
                    'term_id'    => $activeTerm->id,
                    'status'     => 'enrolled',
                ]);
            }

            return ['success' => 'Successfully enrolled in ' . $section->course->code . '.'];
        });

        if (isset($outcome['error'])) {
            return back()->with('error', $outcome['error']);
        }

        return redirect()->route('enrollment.index')->with('success', $outcome['success']);
    }

    public function destroy(Request $request, Enrollment $enrollment): RedirectResponse
    {
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if ($enrollment->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $activeTerm || ! $activeTerm->enrollment_open) {
            return back()->with('error', 'You can only drop courses during the enrollment period.');
        }

        $enrollment->update(['status' => 'dropped']);

        return redirect()->route('enrollment.index')->with('success', 'Course dropped successfully.');
    }
}
