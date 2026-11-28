<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Academia</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:300,400,500,600,700|ibm-plex-mono:400,500,600" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="h-full bg-ent-bg font-sans text-ent-text antialiased">

<div class="flex h-full min-h-screen" x-data="{ sidebarOpen: false }">

    {{-- Mobile backdrop --}}
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="no-print fixed inset-0 z-30 bg-black/60 backdrop-blur-xs md:hidden"
        aria-hidden="true"
        style="display: none;"
    ></div>

    {{-- ── Sidebar ──────────────────────────────────────────────────────── --}}
    <aside
        class="no-print fixed inset-y-0 left-0 z-40 flex w-60 flex-col border-r border-ent-border bg-ent-surface transition-transform duration-200 md:translate-x-0"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        aria-label="Sidebar"
    >

        {{-- Logo --}}
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-ent-border px-5">
            <svg class="h-7 w-7 shrink-0 text-ent-primary" viewBox="0 0 92 76" fill="none" aria-hidden="true">
                <path d="M8 63c14-6 27-3 37 5 11-8 25-11 40-5" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M42 61C24 52 14 37 15 16c12 9 21 21 27 39M43 57C30 42 26 24 33 6c9 13 13 28 12 46M47 53C42 34 46 17 60 3c3 17-1 33-11 47M50 53c1-17 9-31 26-41-2 17-11 30-24 42" fill="currentColor"/>
                <path d="M4 67c15-7 29-6 42 3 14-9 28-10 42-3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
            <span class="font-mono text-xs font-semibold uppercase tracking-widest text-ent-text">Academia</span>
        </div>

        {{-- Navigation --}}
        <nav class="flex flex-1 flex-col gap-0.5 overflow-y-auto px-3 py-4" aria-label="Main navigation">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="home">
                Dashboard
            </x-nav-link>
            <x-nav-link :href="route('profile.show')" :active="request()->routeIs('profile.*')" icon="user">
                My Profile
            </x-nav-link>
            <div class="my-2 border-t border-ent-border"></div>
            <p class="mb-1 px-3 text-[10px] font-semibold uppercase tracking-widest text-ent-muted">Academic</p>
            <x-nav-link :href="route('enrollment.index')" :active="request()->routeIs('enrollment.*')" icon="clipboard-list">
                Enrollment
            </x-nav-link>
            <x-nav-link :href="route('grades.index')" :active="request()->routeIs('grades.*')" icon="academic-cap">
                Grades
            </x-nav-link>
            <x-nav-link :href="route('schedule.index')" :active="request()->routeIs('schedule.*')" icon="calendar">
                Schedule
            </x-nav-link>
            <x-nav-link :href="route('transcript.index')" :active="request()->routeIs('transcript.*')" icon="document-text">
                Transcript
            </x-nav-link>
            <div class="my-2 border-t border-ent-border"></div>
            <p class="mb-1 px-3 text-[10px] font-semibold uppercase tracking-widest text-ent-muted">Finance & Info</p>
            <x-nav-link :href="route('financial.index')" :active="request()->routeIs('financial.*')" icon="credit-card">
                Fees & Payments
            </x-nav-link>
            <x-nav-link :href="route('announcements.index')" :active="request()->routeIs('announcements.*')" icon="bell">
                Announcements
            </x-nav-link>
        </nav>

        {{-- User badge + sign out --}}
        <div class="border-t border-ent-border px-3 py-3">
            <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ent-primary text-xs font-bold text-white">
                    {{ auth()->user()->initials }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-xs font-semibold text-ent-text">{{ auth()->user()->name }}</p>
                    <p class="truncate text-[10px] text-ent-muted">{{ auth()->user()->student_id }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">
                @csrf
                <button type="submit"
                    class="w-full rounded-lg px-3 py-1.5 text-left text-xs font-medium text-ent-muted transition hover:bg-ent-surface-2 hover:text-ent-danger">
                    Sign out
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main area ───────────────────────────────────────────────────── --}}
    <div class="flex flex-1 flex-col md:pl-60">

        {{-- Top bar --}}
        <header class="no-print sticky top-0 z-20 flex h-14 items-center justify-between border-b border-ent-border bg-ent-surface/80 px-4 sm:px-6 backdrop-blur">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    :aria-expanded="sidebarOpen.toString()"
                    aria-label="Toggle navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-ent-border text-ent-muted hover:bg-ent-surface-2 hover:text-ent-text md:hidden"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm text-ent-muted">
                    <a href="{{ route('dashboard') }}" class="hover:text-ent-text">Home</a>
                    @hasSection('breadcrumb')
                        <span class="text-ent-border" aria-hidden="true">/</span>
                        @yield('breadcrumb')
                    @endif
                </nav>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden text-xs text-ent-muted sm:block">
                    {{ now()->format('D, d M Y') }}
                </span>
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-ent-primary text-xs font-bold text-white" aria-hidden="true">
                    {{ auth()->user()->initials }}
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="flex-1 px-4 py-6 sm:px-6 print-container">

            {{-- Flash messages --}}
            @if(session('success'))
                <div role="status" aria-live="polite" class="mb-4 flex items-center gap-3 rounded-lg border border-ent-success/30 bg-ent-success/10 px-4 py-3 text-sm text-ent-success"
                     x-data="{ show: true }" x-show="show" x-transition>
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                    <button type="button" @click="show=false" class="ml-auto inline-flex h-8 w-8 items-center justify-center rounded text-ent-muted hover:text-ent-text" aria-label="Dismiss">×</button>
                </div>
            @endif
            @if(session('error'))
                <div role="alert" class="mb-4 flex items-center gap-3 rounded-lg border border-ent-danger/30 bg-ent-danger/10 px-4 py-3 text-sm text-ent-danger"
                     x-data="{ show: true }" x-show="show" x-transition>
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>{{ session('error') }}</span>
                    <button type="button" @click="show=false" class="ml-auto inline-flex h-8 w-8 items-center justify-center rounded text-ent-muted hover:text-ent-text" aria-label="Dismiss">×</button>
                </div>
            @endif
            @if(session('info'))
                <div role="status" aria-live="polite" class="mb-4 flex items-center gap-3 rounded-lg border border-ent-primary/30 bg-ent-primary/10 px-4 py-3 text-sm text-ent-primary-text"
                     x-data="{ show: true }" x-show="show" x-transition>
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('info') }}</span>
                    <button type="button" @click="show=false" class="ml-auto inline-flex h-8 w-8 items-center justify-center rounded text-ent-muted hover:text-ent-text" aria-label="Dismiss">×</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
