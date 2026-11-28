@extends('layouts.app')

@section('title', 'Edit Profile')
@section('breadcrumb')
    <a href="{{ route('profile.show') }}" class="hover:text-ent-text">My Profile</a>
    <span class="mx-1 text-ent-border">/</span>
    <span class="text-ent-text">Edit</span>
@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-ent-text">Edit Profile</h1>
    <p class="text-sm text-ent-muted">Update your personal and contact information.</p>
</div>

<form method="POST" action="{{ route('profile.update') }}" class="max-w-2xl" x-data="{ submitting: false }" @submit="submitting = true">
    @csrf
    @method('PUT')

    <div class="rounded-xl border border-ent-border bg-ent-surface p-6 shadow-sm space-y-5">
        <h3 class="text-sm font-semibold uppercase tracking-widest text-ent-muted">Academic Info</h3>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="name" class="block text-xs font-medium text-ent-muted mb-1">Full Name</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name', $user->name) }}"
                    class="w-full rounded-lg bg-ent-surface-2 border border-ent-border px-3 py-2 text-sm text-ent-text placeholder:text-ent-muted focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none">
                @error('name')<p class="mt-1 text-xs text-ent-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="program" class="block text-xs font-medium text-ent-muted mb-1">Program</label>
                <input type="text" id="program" name="program"
                    value="{{ old('program', $user->profile?->program) }}"
                    class="w-full rounded-lg bg-ent-surface-2 border border-ent-border px-3 py-2 text-sm text-ent-text placeholder:text-ent-muted focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none">
                @error('program')<p class="mt-1 text-xs text-ent-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="year_level" class="block text-xs font-medium text-ent-muted mb-1">Year Level</label>
                <select id="year_level" name="year_level"
                    class="w-full rounded-lg bg-ent-surface-2 border border-ent-border px-3 py-2 text-sm text-ent-text focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none">
                    @for($y = 1; $y <= 5; $y++)
                        <option value="{{ $y }}" {{ old('year_level', $user->profile?->year_level) == $y ? 'selected' : '' }}>
                            Year {{ $y }}
                        </option>
                    @endfor
                </select>
                @error('year_level')<p class="mt-1 text-xs text-ent-danger">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="section" class="block text-xs font-medium text-ent-muted mb-1">Section</label>
                <input type="text" id="section" name="section"
                    value="{{ old('section', $user->profile?->section) }}"
                    class="w-full rounded-lg bg-ent-surface-2 border border-ent-border px-3 py-2 text-sm text-ent-text placeholder:text-ent-muted focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none">
                @error('section')<p class="mt-1 text-xs text-ent-danger">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="pt-4 border-t border-ent-border">
            <h3 class="text-sm font-semibold uppercase tracking-widest text-ent-muted mb-4">Contact Information</h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="contact_number" class="block text-xs font-medium text-ent-muted mb-1">Contact Number</label>
                    <input type="text" id="contact_number" name="contact_number"
                        value="{{ old('contact_number', $user->profile?->contact_number) }}"
                        class="w-full rounded-lg bg-ent-surface-2 border border-ent-border px-3 py-2 text-sm text-ent-text placeholder:text-ent-muted focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none">
                    @error('contact_number')<p class="mt-1 text-xs text-ent-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="guardian_name" class="block text-xs font-medium text-ent-muted mb-1">Guardian Name</label>
                    <input type="text" id="guardian_name" name="guardian_name"
                        value="{{ old('guardian_name', $user->profile?->guardian_name) }}"
                        class="w-full rounded-lg bg-ent-surface-2 border border-ent-border px-3 py-2 text-sm text-ent-text placeholder:text-ent-muted focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none">
                    @error('guardian_name')<p class="mt-1 text-xs text-ent-danger">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="guardian_contact" class="block text-xs font-medium text-ent-muted mb-1">Guardian Contact</label>
                    <input type="text" id="guardian_contact" name="guardian_contact"
                        value="{{ old('guardian_contact', $user->profile?->guardian_contact) }}"
                        class="w-full rounded-lg bg-ent-surface-2 border border-ent-border px-3 py-2 text-sm text-ent-text placeholder:text-ent-muted focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none">
                    @error('guardian_contact')<p class="mt-1 text-xs text-ent-danger">{{ $message }}</p>@enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="address" class="block text-xs font-medium text-ent-muted mb-1">Address</label>
                    <textarea id="address" name="address" rows="3"
                        class="w-full rounded-lg bg-ent-surface-2 border border-ent-border px-3 py-2 text-sm text-ent-text placeholder:text-ent-muted focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none resize-none">{{ old('address', $user->profile?->address) }}</textarea>
                    @error('address')<p class="mt-1 text-xs text-ent-danger">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 flex gap-3">
        <button type="submit"
            :disabled="submitting"
            :aria-busy="submitting.toString()"
            class="inline-flex items-center gap-2 rounded-lg bg-ent-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-ent-primary-h disabled:cursor-wait disabled:opacity-70">
            <span x-text="submitting ? 'Saving…' : 'Save Changes'">Save Changes</span>
        </button>
        <a href="{{ route('profile.show') }}"
           class="inline-flex items-center rounded-lg border border-ent-border px-4 py-2 text-sm font-semibold text-ent-muted transition hover:bg-ent-surface-2 hover:text-ent-text">
            Cancel
        </a>
    </div>
</form>
@endsection
