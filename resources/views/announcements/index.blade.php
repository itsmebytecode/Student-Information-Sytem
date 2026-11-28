@extends('layouts.app')

@section('title', 'Announcements')
@section('breadcrumb')<span class="text-ent-text">Announcements</span>@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-ent-text">Announcements</h1>
    <p class="text-sm text-ent-muted">Latest news and notices.</p>
</div>

{{-- Category filter --}}
<div class="mb-4 flex flex-wrap gap-2">
    <a href="{{ route('announcements.index') }}"
       class="rounded-full px-4 py-1.5 text-sm font-semibold transition
              {{ ! $category ? 'bg-ent-primary text-white' : 'bg-ent-surface-2 text-ent-muted border border-ent-border hover:text-ent-text' }}">
        All
    </a>
    @foreach($categories as $cat)
    <a href="{{ route('announcements.index', ['category' => $cat]) }}"
       class="rounded-full px-4 py-1.5 text-sm font-semibold capitalize transition
              {{ $category === $cat ? 'bg-ent-primary text-white' : 'bg-ent-surface-2 text-ent-muted border border-ent-border hover:text-ent-text' }}">
        {{ ucfirst($cat) }}
    </a>
    @endforeach
</div>

@if($announcements->isEmpty())
    <x-empty-state title="No announcements" message="There are no active announcements at this time."/>
@else
<div class="space-y-3">
    @foreach($announcements as $ann)
    @php
        $catColor = match($ann->category) {
            'emergency' => 'danger',
            'financial' => 'warning',
            'academic'  => 'primary',
            default     => 'default',
        };
    @endphp
    <a href="{{ route('announcements.show', $ann) }}"
       class="block rounded-xl border {{ $ann->is_pinned ? 'border-ent-warning/50' : 'border-ent-border' }} bg-ent-surface p-5 shadow-sm transition hover:bg-ent-surface-2/60">
        <div class="flex items-start gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    @if($ann->is_pinned)
                    <span class="text-ent-warning text-xs font-bold">📌 Pinned</span>
                    @endif
                    <x-badge :color="$catColor">{{ ucfirst($ann->category) }}</x-badge>
                    <span class="text-xs text-ent-muted">{{ $ann->published_at->diffForHumans() }}</span>
                </div>
                <h2 class="text-sm font-semibold text-ent-text">{{ $ann->title }}</h2>
                <p class="mt-1 text-xs text-ent-muted line-clamp-2">{{ Str::limit($ann->body, 160) }}</p>
            </div>
            <svg class="h-4 w-4 shrink-0 text-ent-muted mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </div>
    </a>
    @endforeach
</div>

<div class="mt-6">
    {{ $announcements->links() }}
</div>
@endif
@endsection
