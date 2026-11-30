{{-- Centred card layout shared by the admin sign-in and password screens. --}}
@props(['title'])
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>{{ $title }} | Dawistet Admin</title>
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
            {{ $slot }}
        </div>
    </main>
</body>
</html>
