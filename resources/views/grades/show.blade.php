@extends('layouts.app')

@section('title', 'Grades – ' . $term->label)
@section('breadcrumb')
    <a href="{{ route('grades.index') }}" class="hover:text-ent-text">Grades</a>
    <span class="mx-1 text-ent-border">/</span>
    <span class="text-ent-text">{{ $term->label }}</span>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-ent-text">{{ $term->label }} &mdash; {{ $term->school_year }}</h1>
    <p class="text-sm text-ent-muted">
        Term GWA:
        <span class="font-bold {{ $termGwa && $termGwa <= 1.50 ? 'text-ent-success' : 'text-ent-accent' }}">
            {{ $termGwa ? number_format($termGwa, 4) : '—' }}
        </span>
    </p>
</div>

<x-data-table>
    <table class="w-full text-sm">
        <thead class="bg-ent-surface-2">
            <tr>
                @foreach(['Code', 'Course Title', 'Units', 'Midterm', 'Finals', 'Final Grade', 'Remarks'] as $h)
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-ent-muted">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-ent-border">
            @forelse($enrollments as $enrollment)
            @php $grade = $enrollment->grade; $course = $enrollment->section->course; @endphp
            <tr class="hover:bg-ent-surface-2/60 transition">
                <td class="px-4 py-3">
                    <span class="rounded bg-ent-primary/15 px-1.5 py-0.5 text-xs font-bold text-ent-primary">{{ $course->code }}</span>
                </td>
                <td class="px-4 py-3 font-medium text-ent-text">{{ $course->title }}</td>
                <td class="px-4 py-3 text-ent-muted">{{ $course->units }}</td>
                <td class="px-4 py-3 text-ent-muted">{{ $grade?->midterm ? number_format($grade->midterm, 2) : '—' }}</td>
                <td class="px-4 py-3 text-ent-muted">{{ $grade?->finals ? number_format($grade->finals, 2) : '—' }}</td>
                <td class="px-4 py-3 font-bold {{ $grade?->final_grade && $grade->final_grade <= 1.50 ? 'text-ent-success' : 'text-ent-accent' }}">
                    {{ $grade?->final_grade ? number_format($grade->final_grade, 2) : '—' }}
                </td>
                <td class="px-4 py-3">
                    @if($grade?->remarks)
                        @php $rColor = match($grade->remarks) { 'passed' => 'success', 'failed' => 'danger', 'incomplete' => 'warning', default => 'default' }; @endphp
                        <x-badge :color="$rColor">{{ ucfirst($grade->remarks) }}</x-badge>
                    @else
                        <x-badge>Pending</x-badge>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-4 py-6 text-center text-xs text-ent-muted">No data.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-data-table>
@endsection
