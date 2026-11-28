@extends('layouts.app')

@section('title', 'Transcript of Records')
@section('breadcrumb')<span class="text-ent-text">Transcript</span>@endsection

@section('content')
{{-- Print button (hidden on print) --}}
<div class="mb-6 flex items-center justify-between no-print">
    <div>
        <h1 class="text-xl font-bold text-ent-text">Transcript of Records</h1>
        <p class="text-sm text-ent-muted">Official academic record for printing.</p>
    </div>
    <button onclick="window.print()"
        class="inline-flex items-center gap-2 rounded-lg bg-ent-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-ent-primary-h">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
        Print / Save PDF
    </button>
</div>

<div class="rounded-xl border border-ent-border bg-ent-surface shadow-sm p-8 print-container">
    {{-- Header --}}
    <div class="mb-8 border-b border-ent-border pb-6 text-center">
        <div class="flex justify-center mb-3">
            <svg class="h-12 w-12 text-ent-primary" viewBox="0 0 92 76" fill="none">
                <path d="M8 63c14-6 27-3 37 5 11-8 25-11 40-5" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M42 61C24 52 14 37 15 16c12 9 21 21 27 39M43 57C30 42 26 24 33 6c9 13 13 28 12 46M47 53C42 34 46 17 60 3c3 17-1 33-11 47M50 53c1-17 9-31 26-41-2 17-11 30-24 42" fill="currentColor"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold uppercase tracking-widest text-ent-text">Academia</h1>
        <p class="text-sm text-ent-muted">Official Transcript of Records</p>
    </div>

    {{-- Student info --}}
    <div class="mb-8 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
        <div>
            <p class="text-xs uppercase tracking-wider text-ent-muted">Student Name</p>
            <p class="font-semibold text-ent-text">{{ $user->name }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wider text-ent-muted">Student ID</p>
            <p class="font-mono font-semibold text-ent-text">{{ $user->student_id }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wider text-ent-muted">Program</p>
            <p class="font-semibold text-ent-text">{{ $user->profile?->program ?? '—' }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wider text-ent-muted">Year Level</p>
            <p class="font-semibold text-ent-text">Year {{ $user->profile?->year_level ?? '—' }}</p>
        </div>
    </div>

    @if(empty($termData))
        <p class="text-center text-sm text-ent-muted py-8">No academic records found.</p>
    @else
    @foreach($termData as $td)
    @php $released = $td['enrollments']->filter(fn($e) => $e->grade && $e->grade->released_at); @endphp
    <div class="mb-8">
        <div class="mb-2 flex items-center justify-between">
            <h2 class="text-sm font-bold uppercase tracking-widest text-ent-text">{{ $td['term']->label }} &mdash; {{ $td['term']->school_year }}</h2>
            @if($td['gwa'])
            <span class="text-sm font-bold text-ent-accent">GWA: {{ number_format($td['gwa'], 4) }}</span>
            @endif
        </div>
        <x-data-table>
        <table class="w-full text-sm">
            <thead class="bg-ent-surface-2">
                <tr>
                    @foreach(['Course Code', 'Course Title', 'Units', 'Final Grade', 'Remarks'] as $h)
                    <th scope="col" class="px-3 py-2 text-left text-xs font-semibold uppercase text-ent-muted border-b border-ent-border">{{ $h }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-ent-border">
                @foreach($td['enrollments'] as $enrollment)
                @php $grade = $enrollment->grade; $course = $enrollment->section->course; @endphp
                <tr>
                    <td class="px-3 py-2 font-mono text-xs text-ent-primary-text">{{ $course->code }}</td>
                    <td class="px-3 py-2 text-ent-text">{{ $course->title }}</td>
                    <td class="px-3 py-2 font-mono tabular-nums text-ent-muted">{{ $course->units }}</td>
                    <td class="px-3 py-2 font-mono tabular-nums font-bold {{ $grade?->final_grade && $grade->final_grade <= 1.50 ? 'text-ent-success' : 'text-ent-accent' }}">
                        {{ $grade?->final_grade ? number_format($grade->final_grade, 2) : '—' }}
                    </td>
                    <td class="px-3 py-2 text-ent-muted text-xs">
                        {{ $grade?->remarks ? ucfirst($grade->remarks) : 'Pending' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </x-data-table>
    </div>
    @endforeach

    {{-- Cumulative GWA --}}
    <div class="mt-6 border-t border-ent-border pt-4 flex items-center justify-between">
        <p class="text-sm font-semibold uppercase tracking-widest text-ent-muted">Cumulative GWA</p>
        <p class="text-xl font-bold {{ $cumulativeGwa && $cumulativeGwa <= 1.50 ? 'text-ent-success' : 'text-ent-accent' }}">
            {{ $cumulativeGwa ? number_format($cumulativeGwa, 4) : '—' }}
        </p>
    </div>
    @if($cumulativeGwa && $cumulativeGwa <= 1.50)
    <div class="mt-3 rounded-lg bg-ent-success/10 border border-ent-success/30 px-4 py-2 text-sm font-semibold text-ent-success text-center">
        🏅 With Honours (GWA ≤ 1.50)
    </div>
    @endif
    @endif
</div>
@endsection
