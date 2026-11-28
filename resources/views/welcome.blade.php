<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Academia') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:300,400,500,600,700|ibm-plex-mono:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ent-bg font-sans text-ent-text antialiased selection:bg-ent-primary selection:text-white">
    <div class="mx-auto flex min-h-screen w-full max-w-6xl flex-col justify-between px-6 py-8 sm:px-8 lg:px-12">
        <header class="flex items-center justify-between border-b border-ent-border pb-6">
            <a href="{{ url('/') }}" aria-label="Academia home" class="inline-flex items-center gap-3 rounded-sm">
                <svg class="h-8 w-8 shrink-0 text-ent-primary-text" viewBox="0 0 92 76" fill="none" aria-hidden="true">
                    <path d="M8 63c14-6 27-3 37 5 11-8 25-11 40-5" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M42 61C24 52 14 37 15 16c12 9 21 21 27 39M43 57C30 42 26 24 33 6c9 13 13 28 12 46M47 53C42 34 46 17 60 3c3 17-1 33-11 47M50 53c1-17 9-31 26-41-2 17-11 30-24 42" fill="currentColor" />
                    <path d="M4 67c15-7 29-6 42 3 14-9 28-10 42-3" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                </svg>
                <span class="flex flex-col">
                    <span class="font-sans text-lg font-bold tracking-[0.14em] text-ent-text leading-none">ACADEMIA</span>
                    <span class="mt-1 font-mono text-[11px] font-medium uppercase tracking-[0.12em] text-ent-muted">Student Information System</span>
                </span>
            </a>

            @if (Route::has('login'))
                <nav aria-label="Primary navigation" class="flex items-center gap-3">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-flex items-center rounded-lg bg-ent-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-ent-primary-h"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center rounded-lg bg-ent-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-ent-primary-h"
                        >
                            Sign in
                        </a>
                    @endauth
                </nav>
            @endif
        </header>

        <main class="my-auto py-12 lg:py-16">
            <div class="max-w-2xl space-y-6">
                <p class="font-mono text-xs font-semibold uppercase tracking-[0.14em] text-ent-primary-text">
                    Academic Portal
                </p>
                <h1 class="text-4xl font-bold leading-tight tracking-tight text-ent-text sm:text-5xl">
                    Focused student records and enrollment management.
                </h1>
                <p class="max-w-xl text-base leading-7 text-ent-muted">
                    Access your class schedule, grades, transcript, fees, and institutional updates with your student ID.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-flex items-center rounded-lg bg-ent-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-ent-primary-h"
                        >
                            Open Dashboard
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center rounded-lg bg-ent-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-ent-primary-h"
                            >
                                Sign in to Portal
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <section aria-label="System highlights" class="mt-12 grid grid-cols-1 gap-6 border-t border-ent-border pt-8 sm:grid-cols-3">
                <div class="rounded-xl border border-ent-border bg-ent-surface p-6 shadow-sm">
                    <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-ent-muted">01 · Identity</p>
                    <h2 class="mt-2 text-base font-bold text-ent-text">Student ID Access</h2>
                    <p class="mt-2 text-sm leading-6 text-ent-muted">Sign in directly with your institutional student identifier.</p>
                </div>
                <div class="rounded-xl border border-ent-border bg-ent-surface p-6 shadow-sm">
                    <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-ent-muted">02 · Records</p>
                    <h2 class="mt-2 text-base font-bold text-ent-text">Clear Hierarchy</h2>
                    <p class="mt-2 text-sm leading-6 text-ent-muted">Structured views for enrollment, grades, and term schedules.</p>
                </div>
                <div class="rounded-xl border border-ent-border bg-ent-surface p-6 shadow-sm">
                    <p class="font-mono text-xs font-semibold uppercase tracking-[0.12em] text-ent-muted">03 · Access</p>
                    <h2 class="mt-2 text-base font-bold text-ent-text">Keyboard Ready</h2>
                    <p class="mt-2 text-sm leading-6 text-ent-muted">High-contrast typography with explicit focus states throughout.</p>
                </div>
            </section>
        </main>

        <footer class="flex flex-wrap items-center justify-between gap-4 border-t border-ent-border pt-6 text-xs text-ent-muted">
            <p>© {{ date('Y') }} Academia School Management System</p>
            <p class="font-mono uppercase tracking-wider">Enterprise Design System</p>
        </footer>
    </div>
</body>
</html>
