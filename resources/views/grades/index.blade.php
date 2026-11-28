@extends('layouts.app')

@section('title', 'Grades')
@section('breadcrumb')<span class="text-ent-text">Grades</span>@endsection

@section('content')
<div class="mb-6 flex items-start justify-between">
    <div>
        <h1 class="text-xl font-bold text-ent-text">Academic Grades</h1>
        <p class="text-sm text-ent-muted">
            Cumulative GWA:
            <span class="font-bold {{ $cumulativeGwa && $cumulativeGwa <= 1.50 ? 'text-ent-success' : 'text-ent-accent' }}">
                {{ $cumulativeGwa ? number_format($cumulativeGwa, 4) : '—' }}
            </span>
            @if($cumulativeGwa && $cumulativeGwa <= 1.50)
                <span class="ml-2 inline-flex items-center rounded-full bg-ent-success/15 px-2 py-0.5 text-xs font-bold text-ent-success">🏅 With Honours</span>
            @endif
        </p>
    </div>
</div>

@if($terms->isEmpty())
    <x-empty-state title="No grade records" message="Grades will appear here once you have enrollments and grades are released."/>
@else

{{-- Term pills --}}
<div class="mb-4 flex flex-wrap gap-2" x-data="{ active: @json((int) $selectedTermId) }">
    @foreach($terms as $term)
    <a href="{{ route('grades.index', ['term' => $term->id]) }}"
       @if($selectedTermId == $term->id) aria-current="true" @endif
       class="rounded-full px-4 py-1.5 text-sm font-semibold transition
              {{ $selectedTermId == $term->id
                  ? 'bg-ent-primary text-white'
                  : 'bg-ent-surface-2 text-ent-muted hover:text-ent-text border border-ent-border' }}">
        {{ $term->label }} {{ $term->school_year }}
    </a>
    @endforeach
</div>

@foreach($gradesByTerm as $termId => $data)
@if($selectedTermId == $termId)
@php $termEnrollments = $data['enrollments']; $termGwa = $data['gwa']; @endphp

<div class="mb-6 flex items-center justify-between rounded-xl border border-ent-border bg-ent-surface px-5 py-4">
    <div>
        <h2 class="text-sm font-semibold text-ent-text">{{ $data['term']->label }} &mdash; {{ $data['term']->school_year }}</h2>
    </div>
    <div class="text-right">
        <p class="text-xs text-ent-muted">Term GWA</p>
        <p class="text-xl font-bold {{ $termGwa && $termGwa <= 1.50 ? 'text-ent-success' : 'text-ent-accent' }}">
            {{ $termGwa ? number_format($termGwa, 4) : '—' }}
        </p>
    </div>
</div>

<x-data-table>
    <table class="w-full text-sm">
        <thead class="bg-ent-surface-2">
            <tr>
                @foreach(['Code', 'Course Title', 'Units', 'Midterm', 'Finals', 'Final Grade', 'Remarks'] as $h)
                <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-ent-muted">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-ent-border">
            @forelse($termEnrollments as $enrollment)
            @php $grade = $enrollment->grade; $course = $enrollment->section->course; @endphp
            <tr class="hover:bg-ent-surface-2/60 transition">
                <td class="px-4 py-3">
                    <span class="rounded bg-ent-primary/15 px-1.5 py-0.5 text-xs font-bold text-ent-primary">{{ $course->code }}</span>
                </td>
                <td class="px-4 py-3 font-medium text-ent-text">{{ $course->title }}</td>
                <td class="px-4 py-3 text-ent-muted">{{ $course->units }}</td>
                <td class="px-4 py-3 text-ent-muted">{{ $grade?->midterm ? number_format($grade->midterm, 2) : '—' }}</td>
                <td class="px-4 py-3 text-ent-muted">{{ $grade?->finals ? number_format($grade->finals, 2) : '—' }}</td>
                <td class="px-4 py-3 font-bold
                    {{ $grade?->final_grade && $grade->final_grade <= 1.50 ? 'text-ent-success' : 'text-ent-accent' }}">
                    {{ $grade?->final_grade ? number_format($grade->final_grade, 2) : '—' }}
                </td>
                <td class="px-4 py-3">
                    @if($grade?->remarks)
                        @php
                            $rColor = match($grade->remarks) {
                                'passed'     => 'success',
                                'failed'     => 'danger',
                                'incomplete' => 'warning',
                                'dropped'    => 'default',
                                default      => 'default',
                            };
                        @endphp
                        <x-badge :color="$rColor">{{ ucfirst($grade->remarks) }}</x-badge>
                    @else
                        <x-badge>Pending</x-badge>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-ent-muted">No enrollments for this term.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-data-table>
@endif
@endforeach
@endif
@endsection
