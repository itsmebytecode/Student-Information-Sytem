@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-ent-text">Welcome back, {{ $user->name }}</h1>
    <p class="mt-1 text-sm text-ent-muted">
        {{ $user->student_id }}
        @if($activeTerm)
            &middot; {{ $activeTerm->label }}, {{ $activeTerm->school_year }}
        @endif
    </p>
</div>

{{-- Stat cards --}}
<div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <x-stat-card
        label="Enrolled Units"
        value="{{ $enrolledUnits }}"
        color="primary"
        icon='<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>'
    />
    <x-stat-card
        label="Courses"
        value="{{ $enrollments->count() }}"
        color="accent"
        icon='<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>'
    />
    <x-stat-card
        label="Current GWA"
        value="{{ $gwa ? number_format($gwa, 2) : '—' }}"
        color="{{ $gwa && $gwa <= 1.50 ? 'success' : 'warning' }}"
        icon='<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>'
    />
    <x-stat-card
        label="Account Balance"
        value="{{ $balance !== null ? '₱' . number_format($balance, 2) : '—' }}"
        color="{{ $balance > 0 ? 'danger' : 'success' }}"
        icon='<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" class="h-4 w-4"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>'
    />
</div>

<div class="grid gap-6 lg:grid-cols-3">

    {{-- Today's schedule --}}
    <div class="rounded-xl border border-ent-border bg-ent-surface shadow-sm">
        <div class="border-b border-ent-border px-5 py-4">
            <h2 class="text-sm font-semibold text-ent-text">Today's Classes</h2>
            <p class="text-xs text-ent-muted">{{ now()->format('l, d F Y') }}</p>
        </div>
        <div class="divide-y divide-ent-border">
            @forelse($todayClasses as $enrollment)
            <div class="flex items-center gap-3 px-5 py-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-ent-primary/10">
                    <span class="text-xs font-bold text-ent-primary">{{ substr($enrollment->section->course->code, 0, 2) }}</span>
                </div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-ent-text">{{ $enrollment->section->course->code }}</p>
                    <p class="truncate text-xs text-ent-muted">
                        {{ substr($enrollment->section->schedule_time_start, 0, 5) }}–{{ substr($enrollment->section->schedule_time_end, 0, 5) }}
                        &middot; {{ $enrollment->section->room }}
                    </p>
                </div>
            </div>
            @empty
            <div class="px-5 py-6 text-center text-xs text-ent-muted">No classes today.</div>
            @endforelse
        </div>
        <div class="border-t border-ent-border px-5 py-3">
            <a href="{{ route('schedule.index') }}" class="text-xs font-medium text-ent-primary hover:underline">View full schedule →</a>
        </div>
    </div>

    {{-- Latest announcements --}}
    <div class="rounded-xl border border-ent-border bg-ent-surface shadow-sm">
        <div class="border-b border-ent-border px-5 py-4">
            <h2 class="text-sm font-semibold text-ent-text">Announcements</h2>
        </div>
        <div class="divide-y divide-ent-border">
            @forelse($announcements as $ann)
            <a href="{{ route('announcements.show', $ann) }}"
               class="flex items-start gap-3 px-5 py-3 transition hover:bg-ent-surface-2/60">
                <span class="mt-0.5 inline-flex h-2 w-2 shrink-0 rounded-full
                    {{ $ann->category === 'emergency' ? 'bg-ent-danger' : ($ann->is_pinned ? 'bg-ent-warning' : 'bg-ent-primary') }}">
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-ent-text">{{ $ann->title }}</p>
                    <p class="text-xs text-ent-muted">{{ $ann->published_at->format('d M Y') }}</p>
                </div>
            </a>
            @empty
            <div class="px-5 py-6 text-center text-xs text-ent-muted">No announcements.</div>
            @endforelse
        </div>
        <div class="border-t border-ent-border px-5 py-3">
            <a href="{{ route('announcements.index') }}" class="text-xs font-medium text-ent-primary hover:underline">All announcements →</a>
        </div>
    </div>

    {{-- Recent grades --}}
    <div class="rounded-xl border border-ent-border bg-ent-surface shadow-sm">
        <div class="border-b border-ent-border px-5 py-4">
            <h2 class="text-sm font-semibold text-ent-text">Recent Grades</h2>
        </div>
        <div class="divide-y divide-ent-border">
            @forelse($recentGrades as $grade)
            <div class="flex items-center justify-between px-5 py-3">
                <div class="min-w-0">
                    <p class="truncate text-sm font-medium text-ent-text">{{ $grade->enrollment->section->course->code }}</p>
                    <p class="truncate text-xs text-ent-muted">{{ $grade->enrollment->section->course->title }}</p>
                </div>
                <span class="ml-3 shrink-0 text-sm font-bold {{ $grade->final_grade <= 1.50 ? 'text-ent-success' : ($grade->remarks === 'failed' ? 'text-ent-danger' : 'text-ent-accent') }}">
                    {{ $grade->final_grade ? number_format($grade->final_grade, 2) : '—' }}
                </span>
            </div>
            @empty
            <div class="px-5 py-6 text-center text-xs text-ent-muted">No grades released yet.</div>
            @endforelse
        </div>
        <div class="border-t border-ent-border px-5 py-3">
            <a href="{{ route('grades.index') }}" class="text-xs font-medium text-ent-primary hover:underline">View all grades →</a>
        </div>
    </div>
</div>
@endsection
