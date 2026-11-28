@props(['color' => 'default'])

@php
$colors = [
    'default'  => 'bg-ent-surface-2 text-ent-muted',
    'primary'  => 'bg-ent-primary/15 text-ent-primary',
    'success'  => 'bg-ent-success/15 text-ent-success',
    'warning'  => 'bg-ent-warning/15 text-ent-warning',
    'danger'   => 'bg-ent-danger/15 text-ent-danger',
    'accent'   => 'bg-ent-accent/15 text-ent-accent',
];
$cls = $colors[$color] ?? $colors['default'];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $cls }}">
    {{ $slot }}
</span>
