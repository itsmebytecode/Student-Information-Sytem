@props(['icon' => '', 'label' => '', 'value' => '', 'trend' => null, 'trendDir' => null, 'color' => 'primary'])

@php
$colorMap = [
    'primary' => 'text-ent-primary bg-ent-primary/10',
    'success' => 'text-ent-success bg-ent-success/10',
    'warning' => 'text-ent-warning bg-ent-warning/10',
    'danger'  => 'text-ent-danger bg-ent-danger/10',
    'accent'  => 'text-ent-accent bg-ent-accent/10',
];
$cc = $colorMap[$color] ?? $colorMap['primary'];
@endphp

<div class="rounded-xl border border-ent-border bg-ent-surface p-5 shadow-sm">
    <div class="flex items-start justify-between">
        <p class="text-xs font-semibold uppercase tracking-widest text-ent-muted">{{ $label }}</p>
        @if($icon)
        <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ $cc }}">
            {!! $icon !!}
        </span>
        @endif
    </div>
    <p class="mt-3 text-3xl font-bold tracking-tight text-ent-text">{{ $value }}</p>
    @if($trend)
    <p class="mt-1 text-xs {{ $trendDir === 'up' ? 'text-ent-success' : 'text-ent-danger' }}">{{ $trend }}</p>
    @endif
</div>
