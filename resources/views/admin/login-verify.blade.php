<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Enter sign-in code | Dawistet Admin</title>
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

            <form method="POST" action="{{ route('admin.login.verify') }}" @class(['panel p-8', 'shake' => $errors->any()])
                  x-data="{ busy: false, left: {{ max(0, (int) $expiresAt - now()->timestamp) }}, ends: 0, get clock() { return Math.floor(this.left / 60) + ':' + String(this.left % 60).padStart(2, '0') } }"
                  x-init="ends = Date.now() + left * 1000; const t = setInterval(() => { left = Math.max(0, Math.round((ends - Date.now()) / 1000)); if (!left) clearInterval(t) }, 1000)"
                  @submit="busy = true">
                @csrf
                <h1 class="text-sm text-center">Enter sign-in code sent to your email</h1>

                <label class="block mt-5">
                    <span class="a-label">Code</span>
                    <input class="a-field text-center font-mono text-2xl tracking-[0.4em]" type="text" name="code" required autofocus
                           inputmode="numeric" autocomplete="one-time-code" maxlength="7" placeholder="000000" @error('code') aria-invalid="true" @enderror />
                </label>

                <p class="mt-3 text-xs text-center muted">
                    <span x-show="left > 0">Expires in <strong class="font-mono" x-text="clock"></strong></span>
                    <span x-show="!left" x-cloak role="alert" style="color:var(--danger)">Code expired. Send a new code.</span>
                </p>

                @if ($errors->any())
                    <p class="mt-4 text-sm font-semibold" style="color:var(--danger)" role="alert">{{ $errors->first() }}</p>
                @elseif (session('status'))
                    <p class="mt-4 text-sm font-semibold" role="status">{{ session('status') }}</p>
                @endif

                <button type="submit" class="btn btn-primary w-full mt-6 py-4" :disabled="busy || !left" x-text="busy ? 'Checking…' : 'Verify and sign in'">Verify and sign in</button>
            </form>

            <form method="POST" action="{{ route('admin.login.resend') }}" class="mt-6 text-center text-sm">
                @csrf
                <span class="muted">Didn’t get it?</span>
                <button type="submit" class="font-semibold hover:text-brand-400 underline">Send a new code</button>
            </form>
            <a href="{{ route('admin.login') }}" class="mt-3 block text-center text-sm muted hover:text-brand-400">← Use a different account</a>
        </div>
    </main>
</body>
</html>
