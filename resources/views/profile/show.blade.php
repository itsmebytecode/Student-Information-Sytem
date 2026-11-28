@extends('layouts.app')

@section('title', 'My Profile')
@section('breadcrumb')<span class="text-ent-text">My Profile</span>@endsection

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-xl font-bold text-ent-text">My Profile</h1>
        <p class="text-sm text-ent-muted">Your personal and academic information.</p>
    </div>
    <a href="{{ route('profile.edit') }}"
       class="inline-flex items-center gap-2 rounded-lg bg-ent-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-ent-primary-h">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        Edit Profile
    </a>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    {{-- Left card: avatar + summary --}}
    <div class="rounded-xl border border-ent-border bg-ent-surface p-6 shadow-sm text-center">
        <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-ent-primary text-2xl font-bold text-white">
            {{ $user->initials }}
        </div>
        <h2 class="text-lg font-bold text-ent-text">{{ $user->name }}</h2>
        <p class="text-sm text-ent-muted">{{ $user->student_id }}</p>
        <div class="mt-4 space-y-2">
            <div class="flex items-center justify-between rounded-lg bg-ent-surface-2 px-3 py-2">
                <span class="text-xs text-ent-muted">Program</span>
                <span class="text-xs font-semibold text-ent-text">{{ $user->profile?->program ?? '—' }}</span>
            </div>
            <div class="flex items-center justify-between rounded-lg bg-ent-surface-2 px-3 py-2">
                <span class="text-xs text-ent-muted">Year Level</span>
                <span class="text-xs font-semibold text-ent-text">Year {{ $user->profile?->year_level ?? '—' }}</span>
            </div>
            <div class="flex items-center justify-between rounded-lg bg-ent-surface-2 px-3 py-2">
                <span class="text-xs text-ent-muted">Section</span>
                <span class="text-xs font-semibold text-ent-text">{{ $user->profile?->section ?? '—' }}</span>
            </div>
        </div>
    </div>

    {{-- Right: detail fields --}}
    <div class="lg:col-span-2 rounded-xl border border-ent-border bg-ent-surface p-6 shadow-sm">
        <h3 class="mb-4 text-sm font-semibold uppercase tracking-widest text-ent-muted">Personal Information</h3>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach([
                ['Full Name', $user->name],
                ['Email Address', $user->email],
                ['Contact Number', $user->profile?->contact_number ?? '—'],
                ['Address', $user->profile?->address ?? '—'],
            ] as [$label, $val])
            <div class="rounded-lg bg-ent-surface-2 px-4 py-3">
                <dt class="text-xs text-ent-muted">{{ $label }}</dt>
                <dd class="mt-1 text-sm font-medium text-ent-text break-words">{{ $val }}</dd>
            </div>
            @endforeach
        </dl>

        <h3 class="mb-4 mt-6 text-sm font-semibold uppercase tracking-widest text-ent-muted">Guardian Information</h3>
        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            @foreach([
                ['Guardian Name', $user->profile?->guardian_name ?? '—'],
                ['Guardian Contact', $user->profile?->guardian_contact ?? '—'],
            ] as [$label, $val])
            <div class="rounded-lg bg-ent-surface-2 px-4 py-3">
                <dt class="text-xs text-ent-muted">{{ $label }}</dt>
                <dd class="mt-1 text-sm font-medium text-ent-text">{{ $val }}</dd>
            </div>
            @endforeach
        </dl>
    </div>
</div>
@endsection
