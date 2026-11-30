<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Sign in | Dawistet Admin</title>
    @include('partials.theme-init')
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="font-sans min-h-screen">
    <x-admin.theme-toggle class="fixed top-5 right-5" />

    <main class="min-h-screen grid place-items-center px-4 py-16">
        <div class="w-full max-w-sm rise">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-3 mb-8" aria-label="Back to site">
                <img src="{{ asset('images/logo-600.webp') }}" srcset="{{ asset('images/logo-600.webp') }} 600w, {{ asset('images/logo-1200.webp') }} 1200w" sizes="240px" alt="{{ config('site.company') }}" class="w-60 h-auto rounded-xl bg-white" width="600" height="362" />
                <span class="font-mono text-[10px] tracking-[0.3em] uppercase muted">Admin</span>
            </a>

            <form method="POST" action="{{ route('admin.login') }}" @class(['panel p-8', 'shake' => $errors->any()])
                  x-data="{ show: false, busy: false }" @submit="busy = true">
                @csrf
                <h1 class="font-display font-extrabold uppercase text-3xl leading-none text-center">Sign in</h1>

                <div class="mt-7 space-y-4">
                    <label class="block">
                        <span class="a-label">Email</span>
                        <input class="a-field" type="email" name="email" value="{{ old('email') }}" required autofocus maxlength="160" autocomplete="username" placeholder="you@dawistet.co.ke" @error('email') aria-invalid="true" @enderror />
                    </label>
                    <div>
                        <label for="password" class="a-label">Password</label>
                        <div class="relative">
                            <input id="password" class="a-field pr-12" :type="show ? 'text' : 'password'" type="password" name="password" required maxlength="200" autocomplete="current-password" placeholder="••••••••" />
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 w-12 grid place-items-center muted hover:text-brand-400"
                                    :aria-label="show ? 'Hide password' : 'Show password'" aria-label="Show password" :aria-pressed="show.toString()">
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A9.7 9.7 0 0112 5c6.5 0 10 7 10 7a17.6 17.6 0 01-3.2 4.2M6.6 6.6C3.9 8.4 2 12 2 12s3.5 7 10 7a9.8 9.8 0 005.4-1.6"/></svg>
                            </button>
                        </div>
                        <a href="{{ route('admin.password.forgot') }}" class="mt-2 inline-block text-sm muted hover:text-brand-400">Forgot password?</a>
                    </div>
                </div>

                @if ($errors->any())
                    <p class="mt-4 text-sm font-semibold" style="color:var(--danger)" role="alert">{{ $errors->first() }}</p>
                @elseif (session('status'))
                    <p class="mt-4 text-sm font-semibold" style="color:var(--ok)" role="status">{{ session('status') }}</p>
                @endif

                <button type="submit" class="btn btn-primary w-full mt-6 py-4" :disabled="busy" x-text="busy ? 'Signing in…' : 'Sign in'">Sign in</button>
            </form>

            <a href="{{ route('home') }}" class="mt-6 block text-center text-sm muted hover:text-brand-400">← Back to site</a>
            @include('partials.powered-by', ['class' => 'mt-10 muted'])
        </div>
    </main>
</body>
</html>
