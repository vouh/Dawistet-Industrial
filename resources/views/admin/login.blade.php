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
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-4 mb-8 text-center" aria-label="Dawistet Technology Industrial Limited — back to site">
                <img src="{{ asset('images/logo-mark-420.png') }}" alt="" class="h-20 w-auto" width="420" height="225" />
                <span class="leading-none">
                    <span class="wordmark wordmark-name text-[30px]">Dawistet</span>
                    <span class="wordmark wordmark-tech text-[14px] mt-1.5 justify-center">Technology</span>
                    <span class="wordmark wordmark-ltd text-[9px] mt-1.5">Industrial Limited</span>
                </span>
                <span class="font-mono text-[10px] tracking-[0.3em] uppercase muted">Admin</span>
            </a>

            <form method="POST" action="{{ route('admin.login') }}" @class(['panel p-8', 'shake' => $errors->any()])
                  x-data="{ show: false, busy: false }" @submit="busy = true">
                @csrf
                <h1 class="font-display font-extrabold uppercase text-3xl leading-none text-center">Sign in</h1>

                <div class="mt-7 space-y-4">
                    <label class="block">
                        <span class="a-label">Email</span>
                        <input class="a-field" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@dawistet.co.ke" @error('email') aria-invalid="true" @enderror />
                    </label>
                    <label class="block">
                        <span class="a-label flex justify-between">Password
                            <button type="button" @click="show = !show" class="normal-case tracking-normal font-sans text-xs hover:text-brand-400" x-text="show ? 'Hide' : 'Show'">Show</button>
                        </span>
                        <input class="a-field" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
                    </label>
                    <label class="flex items-center gap-2 text-sm muted select-none">
                        <input type="checkbox" name="remember" value="1" class="w-4 h-4 accent-[#0a5cd6]" /> Keep me signed in
                    </label>
                </div>

                @if ($errors->any())
                    <p class="mt-4 text-sm font-semibold" style="color:var(--danger)" role="alert">{{ $errors->first() }}</p>
                @endif

                <button type="submit" class="btn btn-primary w-full mt-6 py-4" :disabled="busy" x-text="busy ? 'Signing in…' : 'Sign in'">Sign in</button>
            </form>

            <a href="{{ route('home') }}" class="mt-6 block text-center text-sm muted hover:text-brand-400">← Back to site</a>
        </div>
    </main>
</body>
</html>
