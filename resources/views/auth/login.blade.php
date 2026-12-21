
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Smart Staff') }} | Login</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 antialiased">

    <main class="flex min-h-screen items-center justify-center p-4 sm:p-6 lg:p-8">

        <div class="grid w-full max-w-6xl grid-cols-1 overflow-hidden rounded-3xl bg-white shadow-2xl shadow-slate-300/50 lg:grid-cols-2">

            {{-- LEFT SIDE: BRANDING AND WELCOME PANEL --}}

            <section class="relative flex min-h-[320px] flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-950 via-indigo-950 to-indigo-800 p-8 text-white sm:p-10 lg:min-h-[680px] lg:p-14">

                {{-- Decorative background elements --}}

                <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-12 -top-12 h-56 w-56 rounded-full border border-white/10"></div>

                <div class="pointer-events-none absolute -bottom-32 -left-20 h-80 w-80 rounded-full bg-indigo-500/10 blur-3xl"></div>

                {{-- Brand --}}

                <div class="relative z-10">

                    <div class="flex items-center gap-3">

                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/10 text-xl font-bold shadow-lg ring-1 ring-white/20 backdrop-blur">
                            S
                        </div>

                        <div>
                            <h1 class="text-xl font-bold tracking-wide">
                                SMART STAFF
                            </h1>

                            <p class="text-[10px] font-semibold uppercase tracking-[0.25em] text-indigo-200">
                                Management System
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Welcome message --}}

                <div class="relative z-10 my-10 lg:my-0">

                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-indigo-300/20 bg-white/10 px-4 py-2 text-xs font-medium tracking-wide text-indigo-100 backdrop-blur">

                        <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>

                        YOUR WORKSPACE, CONNECTED

                    </div>

                    <h2 class="max-w-md text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
                        Managing people.

                        <span class="block text-indigo-300">
                            Made simpler.
                        </span>
                    </h2>

                    <p class="mt-6 max-w-md text-sm leading-7 text-slate-300 sm:text-base">
                        Welcome to your central workforce management
                        workspace. Access the tools and information
                        you need to keep your workplace moving forward.
                    </p>

                    {{-- Feature highlights --}}

                    <div class="mt-10 space-y-5">

                        <div class="flex items-center gap-4">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/10">
                                <svg class="h-5 w-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-white">Attendance & Time Management</p>
                                <p class="mt-1 text-xs text-slate-400">Keep track of workforce activity.</p>
                            </div>

                        </div>

                        <div class="flex items-center gap-4">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/10">
                                <svg class="h-5 w-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-white">Leave & Approvals</p>
                                <p class="mt-1 text-xs text-slate-400">Simplify everyday HR processes.</p>
                            </div>

                        </div>

                        <div class="flex items-center gap-4">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/10">
                                <svg class="h-5 w-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M10 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-white">People & Workforce Records</p>
                                <p class="mt-1 text-xs text-slate-400">Keep your workforce organised.</p>
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Footer --}}

                <div class="relative z-10 border-t border-white/10 pt-6">

                    <p class="text-xs text-slate-400">
                        &copy; {{ date('Y') }} Smart Staff Management System.
                        All rights reserved.
                    </p>

                </div>

            </section>


            {{-- RIGHT SIDE: LOGIN FORM --}}

            <section class="flex items-center justify-center px-6 py-12 sm:px-12 lg:px-16">

                <div class="w-full max-w-md">

                    {{-- Mobile branding --}}

                    <div class="mb-10 flex items-center gap-3 lg:hidden">

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-600 text-lg font-bold text-white shadow-lg shadow-indigo-200">
                            S
                        </div>

                        <div>
                            <h2 class="font-bold tracking-wide text-slate-900">
                                SMART STAFF
                            </h2>
                            <p class="text-[10px] uppercase tracking-widest text-slate-500">
                                Management System
                            </p>
                        </div>

                    </div>

                    {{-- Heading --}}

                    <div class="mb-8">

                        <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0"/>
                            </svg>

                        </div>

                        <h2 class="text-3xl font-bold tracking-tight text-slate-900">
                            Welcome back
                        </h2>

                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Sign in to continue to your workspace.
                            We're glad to have you back.
                        </p>

                    </div>

                    {{-- Session status --}}

                    <x-auth-session-status
                        class="mb-5"
                        :status="session('status')"
                    />

                    {{-- Login form --}}

                    <form id="login-form" method="POST" action="{{ route('login') }}" class="space-y-6">

                        @csrf

                        {{-- Email address --}}

                        <div>

                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                                Email Address
                            </label>

                            <div class="relative">

                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">

                                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                                    </svg>

                                </div>

                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="Enter your email address"
                                    class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-3.5 pl-12 pr-4 text-sm text-slate-900 outline-none transition duration-200 placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10"
                                >

                            </div>

                            <x-input-error :messages="$errors->get('email')" class="mt-2" />

                        </div>


                        {{-- Password --}}

                        <div>

                            <div class="mb-2 flex items-center justify-between">

                                <label for="password" class="block text-sm font-semibold text-slate-700">
                                    Password
                                </label>

                                @if (Route::has('password.request'))

                                    <a
                                        href="{{ route('password.request') }}"
                                        class="text-xs font-semibold text-indigo-600 transition hover:text-indigo-800 hover:underline"
                                    >
                                        Forgot password?
                                    </a>

                                @endif

                            </div>

                            <div class="relative">

                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">

                                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 10V7a5 5 0 0110 0v3m-11 0h12a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2v-8a2 2 0 012-2zm5 4v4"/>
                                    </svg>

                                </div>

                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                    class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-3.5 pl-12 pr-12 text-sm text-slate-900 outline-none transition duration-200 placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10"
                                >

                                {{-- Show / Hide password button --}}

                                <button
                                    type="button"
                                    id="password-toggle"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-indigo-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500"
                                >

                                    <svg id="password-eye" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                                        <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                                    </svg>

                                    <svg id="password-eye-off" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.58 10.58a2 2 0 002.84 2.84M9.88 5.1A10.8 10.8 0 0112 5c6.25 0 9.75 7 9.75 7a16 16 0 01-3.05 3.96M6.18 6.18C3.63 7.73 2.25 12 2.25 12s3.5 7 9.75 7a10.8 10.8 0 004.1-.8"/>
                                    </svg>

                                </button>

                            </div>

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />

                        </div>


                        {{-- Remember me --}}

                        <div class="flex items-center justify-between">

                            <label for="remember_me" class="flex cursor-pointer items-center gap-3">

                                <input
                                    id="remember_me"
                                    type="checkbox"
                                    name="remember"
                                    @checked(old('remember'))
                                    class="h-4 w-4 rounded border-slate-300 text-indigo-600 shadow-sm transition focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                                >

                                <span class="text-sm text-slate-600">
                                    Remember me
                                </span>

                            </label>

                        </div>


                        {{-- Submit button --}}

                        <button
                            id="login-submit"
                            type="submit"
                            class="group flex w-full items-center justify-center gap-3 rounded-xl bg-indigo-600 px-6 py-4 text-sm font-bold text-white shadow-lg shadow-indigo-200 transition duration-300 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-300/50 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 active:translate-y-0"
                        >

                            <span>Sign in to your account</span>

                            <svg class="h-5 w-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>

                        </button>

                    </form>


                    {{-- Footer note --}}

                    <div class="mt-10 border-t border-slate-100 pt-6 text-center">

                        <div class="flex items-center justify-center gap-2 text-xs text-slate-400">

                            <svg class="h-4 w-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.5 2a8.5 8.5 0 11-17 0 8.5 8.5 0 0117 0z"/>
                            </svg>

                            Secure access for authorised personnel

                        </div>

                    </div>

                </div>

            </section>

        </div>

    </main>


    {{-- Password visibility interaction --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('password-toggle');

            const eyeIcon = document.getElementById('password-eye');
            const eyeOffIcon = document.getElementById('password-eye-off');

            if (passwordInput && toggleButton) {

                toggleButton.addEventListener('click', function () {

                    const showPassword = passwordInput.type === 'password';

                    passwordInput.type = showPassword ? 'text' : 'password';

                    toggleButton.setAttribute(
                        'aria-label',
                        showPassword ? 'Hide password' : 'Show password'
                    );

                    toggleButton.setAttribute(
                        'aria-pressed',
                        showPassword ? 'true' : 'false'
                    );

                    eyeIcon.classList.toggle('hidden', showPassword);
                    eyeOffIcon.classList.toggle('hidden', !showPassword);

                });

            }

        });
    </script>

</body>
</html>
