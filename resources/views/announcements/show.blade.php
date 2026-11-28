@extends('layouts.app')

@section('title', $announcement->title)
@section('breadcrumb')
    <a href="{{ route('announcements.index') }}" class="hover:text-ent-text">Announcements</a>
    <span class="mx-1 text-ent-border">/</span>
    <span class="text-ent-text truncate max-w-xs">{{ Str::limit($announcement->title, 40) }}</span>
@endsection

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('announcements.index') }}" class="text-sm text-ent-primary hover:underline">← Back</a>
    </div>

    <article class="rounded-xl border border-ent-border bg-ent-surface p-8 shadow-sm">
        @php
        $catColor = match($announcement->category) {
            'emergency' => 'danger',
            'financial' => 'warning',
            'academic'  => 'primary',
            default     => 'default',
        };
        @endphp

        <div class="mb-4 flex flex-wrap items-center gap-2">
            @if($announcement->is_pinned)
            <span class="text-ent-warning text-sm font-bold">📌 Pinned</span>
            @endif
            <x-badge :color="$catColor">{{ ucfirst($announcement->category) }}</x-badge>
            <x-badge>{{ ucfirst($announcement->audience) }}</x-badge>
        </div>

        <h1 class="mb-2 text-2xl font-bold text-ent-text">{{ $announcement->title }}</h1>
        <p class="mb-6 text-xs text-ent-muted">Published {{ $announcement->published_at->format('d F Y, g:i A') }}</p>

        <div class="prose prose-invert prose-sm max-w-none text-ent-muted leading-relaxed whitespace-pre-wrap">{{ $announcement->body }}</div>

        @if($announcement->expires_at)
        <p class="mt-6 text-xs text-ent-warning">
            ⚠ This announcement expires on {{ $announcement->expires_at->format('d F Y') }}.
        </p>
        @endif
    </article>
</div>
@endsection
