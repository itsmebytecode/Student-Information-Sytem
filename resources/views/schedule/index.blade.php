@extends('layouts.app')

@section('title', 'Class Schedule')
@section('breadcrumb')<span class="text-ent-text">Schedule</span>@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-ent-text">Class Schedule</h1>
    <p class="text-sm text-ent-muted">
        @if($activeTerm) {{ $activeTerm->label }}, {{ $activeTerm->school_year }} @else No active term @endif
    </p>
</div>

@if($enrollments->isEmpty())
    <x-empty-state title="No schedule" message="You have no enrolled courses for the current term." cta="Browse Sections" :ctaHref="route('enrollment.available')"/>
@else

{{-- Weekly timetable grid --}}
@php
$colors = ['bg-ent-primary/20 text-ent-primary border-ent-primary/40',
           'bg-ent-accent/20 text-ent-accent border-ent-accent/40',
           'bg-ent-success/20 text-ent-success border-ent-success/40',
           'bg-ent-warning/20 text-ent-warning border-ent-warning/40',
           'bg-ent-danger/20 text-ent-danger border-ent-danger/40',
           'bg-ent-muted/20 text-ent-muted border-ent-muted/40'];
$colorIdx = 0;
$courseColors = [];
foreach($enrollments as $e) {
    $courseColors[$e->section->course->code] = $colors[$colorIdx % count($colors)];
    $colorIdx++;
}
@endphp

<div class="overflow-x-auto rounded-xl border border-ent-border bg-ent-surface shadow-sm mb-6">
    <table class="w-full text-xs" style="min-width:600px">
        <thead class="bg-ent-surface-2">
            <tr>
                <th class="w-16 px-2 py-3 text-left font-semibold text-ent-muted">Time</th>
                @foreach($days as $day)
                <th class="px-2 py-3 text-center font-semibold text-ent-muted">{{ $day }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-ent-border">
            @foreach($timeSlots as $slot)
            @php
                $slotHour = (int)explode(':', $slot)[0];
                $slotMin  = (int)explode(':', $slot)[1];
                $slotTotal = $slotHour * 60 + $slotMin;
            @endphp
            <tr class="hover:bg-ent-surface-2/40">
                <td class="border-r border-ent-border px-2 py-1 font-mono text-ent-muted">{{ $slot }}</td>
                @foreach($days as $day)
                <td class="border-r border-ent-border px-1 py-0.5 align-top">
                    @foreach($pivot[$day] ?? [] as $e)
                    @php
                        $startParts = explode(':', $e->section->schedule_time_start);
                        $endParts   = explode(':', $e->section->schedule_time_end);
                        $startTotal = (int)$startParts[0] * 60 + (int)$startParts[1];
                        $endTotal   = (int)$endParts[0] * 60 + (int)$endParts[1];
                        $show = $slotTotal >= $startTotal && $slotTotal < $endTotal;
                        $isFirst = $slotTotal === $startTotal;
                        $cls = $courseColors[$e->section->course->code] ?? $colors[0];
                    @endphp
                    @if($show)
                        <div class="rounded border {{ $cls }} px-1 py-0.5 mb-0.5">
                            @if($isFirst)
                            <p class="font-bold leading-tight">{{ $e->section->course->code }}</p>
                            <p class="leading-tight opacity-80">{{ $e->section->room }}</p>
                            @endif
                        </div>
                    @endif
                    @endforeach
                </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- List view --}}
<h2 class="mb-3 text-sm font-semibold text-ent-muted uppercase tracking-widest">List View</h2>
<div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($enrollments as $e)
    @php $cls = $courseColors[$e->section->course->code] ?? $colors[0]; @endphp
    <div class="rounded-xl border border-ent-border bg-ent-surface p-4 shadow-sm">
        <div class="flex items-start justify-between">
            <span class="rounded {{ $cls }} border px-2 py-0.5 text-xs font-bold">{{ $e->section->course->code }}</span>
            <x-badge color="primary">{{ $e->section->course->units }} units</x-badge>
        </div>
        <p class="mt-2 text-sm font-semibold text-ent-text">{{ $e->section->course->title }}</p>
        <p class="mt-1 text-xs text-ent-muted">{{ implode(', ', $e->section->schedule_days) }} &middot; {{ substr($e->section->schedule_time_start, 0, 5) }}–{{ substr($e->section->schedule_time_end, 0, 5) }}</p>
        <p class="text-xs text-ent-muted">{{ $e->section->room }} &middot; {{ $e->section->instructor_name }}</p>
    </div>
    @endforeach
</div>
@endif
@endsection
