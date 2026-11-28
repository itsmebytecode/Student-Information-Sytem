@props(['caption' => ''])

<div class="overflow-x-auto rounded-xl border border-ent-border bg-ent-surface shadow-sm">
    @if($caption)
    <p class="border-b border-ent-border px-4 py-2 text-xs text-ent-muted">{{ $caption }}</p>
    @endif
    {{ $slot }}
</div>
