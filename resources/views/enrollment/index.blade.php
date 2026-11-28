@extends('layouts.app')

@section('title', 'My Enrollments')
@section('breadcrumb')<span class="text-ent-text">Enrollment</span>@endsection

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-xl font-bold text-ent-text">My Enrollments</h1>
        <p class="text-sm text-ent-muted">
            @if($activeTerm)
                {{ $activeTerm->label }}, {{ $activeTerm->school_year }}
                &middot; <span class="font-semibold text-ent-text">{{ $totalUnits }} units</span>
            @else
                No active term
            @endif
        </p>
    </div>
    @if($activeTerm?->enrollment_open)
    <a href="{{ route('enrollment.available') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-ent-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-ent-primary-h">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Add Course
    </a>
    @endif
</div>

@if($enrollments->isEmpty())
    <x-empty-state
        title="No enrollments yet"
        message="You are not currently enrolled in any courses for this term."
        :cta="$activeTerm?->enrollment_open ? 'Browse Available Sections' : null"
        :ctaHref="$activeTerm?->enrollment_open ? route('enrollment.available') : null"
    />
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($enrollments as $enrollment)
        @php $course = $enrollment->section->course; @endphp
        <div class="rounded-xl border border-ent-border bg-ent-surface p-5 shadow-sm">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <span class="inline-block rounded bg-ent-primary/15 px-2 py-0.5 text-xs font-bold text-ent-primary">{{ $course->code }}</span>
                    <h3 class="mt-2 text-sm font-semibold text-ent-text leading-tight">{{ $course->title }}</h3>
                </div>
                <x-badge color="primary">{{ $course->units }} units</x-badge>
            </div>
            <div class="space-y-1.5 text-xs text-ent-muted">
                <p class="flex gap-2">
                    <span class="shrink-0">📅</span>
                    {{ implode(', ', $enrollment->section->schedule_days) }}
                    {{ substr($enrollment->section->schedule_time_start, 0, 5) }}–{{ substr($enrollment->section->schedule_time_end, 0, 5) }}
                </p>
                <p class="flex gap-2">
                    <span class="shrink-0">📍</span>{{ $enrollment->section->room }}
                </p>
                <p class="flex gap-2">
                    <span class="shrink-0">👨‍🏫</span>{{ $enrollment->section->instructor_name }}
                </p>
            </div>
            @if($activeTerm?->enrollment_open)
            <form method="POST" action="{{ route('enrollment.destroy', $enrollment) }}" class="mt-4"
                  x-data
                  @submit.prevent="if(confirm('Drop {{ $course->code }}?')) $el.submit()">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-full rounded-lg border border-ent-danger/40 px-3 py-1.5 text-xs font-semibold text-ent-danger transition hover:bg-ent-danger/10">
                    Drop Course
                </button>
            </form>
            @endif
        </div>
        @endforeach
    </div>
@endif
@endsection
