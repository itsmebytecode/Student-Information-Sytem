@props(['title' => 'No data', 'message' => 'Nothing to display here yet.', 'cta' => null, 'ctaHref' => null])

<div class="flex flex-col items-center justify-center rounded-xl border border-ent-border bg-ent-surface px-6 py-16 text-center">
    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-ent-surface-2">
        <svg class="h-7 w-7 text-ent-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
        </svg>
    </div>
    <h3 class="text-sm font-semibold text-ent-text">{{ $title }}</h3>
    <p class="mt-1 text-xs text-ent-muted">{{ $message }}</p>
    @if($cta && $ctaHref)
    <a href="{{ $ctaHref }}"
       class="mt-4 inline-flex items-center rounded-lg bg-ent-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-ent-primary-h">
        {{ $cta }}
    </a>
    @endif
</div>
