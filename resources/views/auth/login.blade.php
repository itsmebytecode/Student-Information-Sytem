<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in · Academia</title>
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

            <span class="hidden font-mono text-xs uppercase tracking-[0.12em] text-ent-muted sm:inline-block">
                Portal · Sign In
            </span>
        </header>

        <main class="my-auto grid grid-cols-1 items-start gap-8 py-8 lg:grid-cols-[minmax(0,28rem)_minmax(0,1fr)] lg:gap-16 lg:py-12">
            <section aria-labelledby="login-heading" class="w-full rounded-xl border border-ent-border bg-ent-surface p-6 shadow-sm sm:p-8">
                <div class="mb-8">
                    <p class="mb-2 font-mono text-xs font-semibold uppercase tracking-[0.14em] text-ent-primary-text">Account Access</p>
                    <h1 id="login-heading" class="text-2xl font-bold tracking-tight text-ent-text sm:text-3xl">
                        Sign in to your account
                    </h1>
                    <p class="mt-2 text-sm leading-6 text-ent-muted">
                        Enter your student ID and password to continue.
                    </p>
                </div>

                @if (session('status'))
                    <div role="status" class="mb-6 rounded-lg border border-ent-success/30 bg-ent-success/10 px-4 py-3 text-sm text-ent-text">
                        <p class="font-semibold text-ent-success">Status</p>
                        <p class="mt-1">{{ session('status') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-lg border border-ent-danger/30 bg-ent-danger/10 px-4 py-3 text-sm text-ent-text">
                        <p class="font-semibold text-ent-danger">Sign-in failed</p>
                        <p class="mt-1">{{ $errors->first('student_id') ?: $errors->first('password') }}</p>
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('login.store') }}"
                    class="space-y-6"
                    onsubmit="const button = this.querySelector('[data-submit]'); button.disabled = true; button.setAttribute('aria-busy', 'true'); button.querySelector('[data-label]').textContent = 'Signing in…'; button.querySelector('[data-spinner]').classList.remove('hidden');"
                >
                    @csrf

                    <div>
                        <label for="student_id" class="mb-2 block text-sm font-semibold text-ent-text">
                            Student ID
                        </label>
                        <input
                            id="student_id"
                            name="student_id"
                            type="text"
                            value="{{ old('student_id') }}"
                            autocomplete="username"
                            required
                            autofocus
                            aria-invalid="{{ $errors->has('student_id') ? 'true' : 'false' }}"
                            @error('student_id') aria-describedby="student_id_error" @enderror
                            placeholder="STU-2026-001"
                            class="block w-full rounded-lg border bg-ent-surface-2 px-3.5 py-2.5 font-mono text-sm text-ent-text transition placeholder:font-sans placeholder:text-ent-muted focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none @error('student_id') border-ent-danger @else border-ent-border @enderror"
                        >
                        @error('student_id')
                            <p id="student_id_error" class="mt-2 text-xs font-medium text-ent-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between gap-4">
                            <label for="password" class="block text-sm font-semibold text-ent-text">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="rounded-sm text-xs font-semibold text-ent-primary-text underline-offset-4 hover:underline">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                required
                                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                @error('password') aria-describedby="password_error" @enderror
                                placeholder="Enter your password"
                                class="block w-full rounded-lg border bg-ent-surface-2 py-2.5 pl-3.5 pr-16 text-sm text-ent-text transition placeholder:text-ent-muted focus:border-ent-primary focus:ring-1 focus:ring-ent-primary focus:outline-none @error('password') border-ent-danger @else border-ent-border @enderror"
                            >
                            <button
                                type="button"
                                data-password-toggle
                                aria-label="Show password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center rounded-r-lg px-3 font-mono text-xs font-semibold uppercase tracking-wider text-ent-muted transition hover:text-ent-text active:text-ent-primary-text"
                            >
                                <span data-toggle-text>Show</span>
                            </button>
                        </div>
                        @error('password')
                            <p id="password_error" class="mt-2 text-xs font-medium text-ent-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-4">
                        <label for="remember" class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-ent-text">
                            <input
                                id="remember"
                                name="remember"
                                type="checkbox"
                                class="h-4 w-4 rounded border-ent-border bg-ent-surface-2 accent-ent-primary"
                            >
                            <span>Keep me signed in</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        data-submit
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-ent-primary px-6 py-3 text-sm font-semibold text-white transition hover:bg-ent-primary-h active:translate-y-px disabled:cursor-wait disabled:opacity-70"
                    >
                        <svg data-spinner class="hidden h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z" />
                        </svg>
                        <span data-label>Sign in</span>
                    </button>
                </form>
            </section>

            <aside aria-label="Portal information" class="hidden flex-col justify-center space-y-8 border-l border-ent-border pl-12 lg:flex">
                <div class="space-y-3">
                    <p class="font-mono text-xs font-semibold uppercase tracking-[0.14em] text-ent-muted">Academia · SIS</p>
                    <h2 class="text-3xl font-bold leading-tight tracking-tight text-ent-text">
                        Academic records, enrollment, and schedules in one place.
                    </h2>
                    <p class="max-w-md text-sm leading-6 text-ent-muted">
                        Use your assigned student ID to access course registration, grades, class schedules, and official announcements.
                    </p>
                </div>

                <dl class="grid max-w-md grid-cols-1 gap-4 border-t border-ent-border pt-6">
                    <div class="flex items-baseline justify-between gap-4">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-ent-muted">ID Format</dt>
                        <dd class="font-mono text-sm font-medium text-ent-text">STU-YYYY-NNN</dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-4">
                        <dt class="text-xs font-semibold uppercase tracking-wider text-ent-muted">Support</dt>
                        <dd class="text-sm text-ent-text">Contact the Registrar for account resets</dd>
                    </div>
                </dl>
            </aside>
        </main>

        <footer class="flex flex-wrap items-center justify-between gap-4 border-t border-ent-border pt-6 text-xs text-ent-muted">
            <p>© {{ date('Y') }} Academia School Management System</p>
            <p class="font-mono uppercase tracking-wider">WCAG 2.2 AA · Enterprise UI</p>
        </footer>
    </div>

    <script>
        document.querySelector('[data-password-toggle]').addEventListener('click', function () {
            const password = document.getElementById('password');
            const showing = password.type === 'password';
            password.type = showing ? 'text' : 'password';
            this.setAttribute('aria-pressed', String(showing));
            this.setAttribute('aria-label', showing ? 'Hide password' : 'Show password');
            this.querySelector('[data-toggle-text]').textContent = showing ? 'Hide' : 'Show';
        });
    </script>
</body>
</html>
