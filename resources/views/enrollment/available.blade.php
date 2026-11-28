@extends('layouts.app')

@section('title', 'Available Sections')
@section('breadcrumb')
    <a href="{{ route('enrollment.index') }}" class="hover:text-ent-text">Enrollment</a>
    <span class="mx-1 text-ent-border">/</span>
    <span class="text-ent-text">Available</span>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-ent-text">Available Sections</h1>
    <p class="text-sm text-ent-muted">
        @if($activeTerm)
            {{ $activeTerm->label }}, {{ $activeTerm->school_year }}
            &middot; Enrollment {{ $activeTerm->enrollment_open ? 'is open' : 'is closed' }}
        @else
            No active term
        @endif
    </p>
</div>

@if($sections->isEmpty())
    <x-empty-state title="No sections available" message="No sections have been scheduled for the current term yet."/>
@else
<x-data-table>
    <table class="w-full text-sm">
        <thead class="bg-ent-surface-2">
            <tr>
                @foreach(['Code', 'Course Title', 'Units', 'Instructor', 'Room', 'Schedule', 'Slots', ''] as $h)
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-ent-muted">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-ent-border">
            @foreach($sections as $section)
            @php
                $alreadyEnrolled = in_array($section->id, $enrolledSectionIds);
                $full = $section->available_slots_val <= 0;
            @endphp
            <tr class="hover:bg-ent-surface-2/60 transition">
                <td class="px-4 py-3">
                    <span class="rounded bg-ent-primary/15 px-1.5 py-0.5 text-xs font-bold text-ent-primary">
                        {{ $section->course->code }}
                    </span>
                </td>
                <td class="px-4 py-3 font-medium text-ent-text">{{ $section->course->title }}</td>
                <td class="px-4 py-3 text-ent-muted">{{ $section->course->units }}</td>
                <td class="px-4 py-3 text-ent-muted">{{ $section->instructor_name }}</td>
                <td class="px-4 py-3 text-ent-muted">{{ $section->room }}</td>
                <td class="px-4 py-3 text-ent-muted text-xs">
                    {{ implode(' ', $section->schedule_days) }}<br>
                    {{ substr($section->schedule_time_start, 0, 5) }}–{{ substr($section->schedule_time_end, 0, 5) }}
                </td>
                <td class="px-4 py-3">
                    <span class="text-xs {{ $full ? 'text-ent-danger' : 'text-ent-success' }}">
                        {{ $section->available_slots_val }}/{{ $section->max_slots }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    @if($alreadyEnrolled)
                        <x-badge color="success">Enrolled</x-badge>
                    @elseif($full)
                        <x-badge color="danger">Full</x-badge>
                    @elseif($activeTerm?->enrollment_open)
                        <form method="POST" action="{{ route('enrollment.store') }}">
                            @csrf
                            <input type="hidden" name="section_id" value="{{ $section->id }}">
                            <button type="submit"
                                class="rounded-lg bg-ent-primary px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-ent-primary-h">
                                Enroll
                            </button>
                        </form>
                    @else
                        <x-badge>Closed</x-badge>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-data-table>
@endif
@endsection
