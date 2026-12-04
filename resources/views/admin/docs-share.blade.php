<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Documentation | Dawistet</title>
    @include('partials.theme-init')
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="font-sans min-h-screen">
    @include('partials.preloader')

    <header class="border-b line bg-[var(--panel)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="font-mono text-[10px] uppercase tracking-[0.22em] muted">Shared documentation</p>
                <p class="font-display font-extrabold uppercase text-lg truncate">Dawistet Industrial</p>
            </div>
            @auth
                <a href="{{ route('admin.docs') }}" class="btn btn-ghost text-sm shrink-0">Open in admin</a>
            @else
                <a href="{{ route('admin.login') }}" class="btn btn-ghost text-sm shrink-0">Admin sign in</a>
            @endauth
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
        @if ($unlocked && $page)
            @include('partials.docs-viewer', [
                'catalog' => $catalog,
                'page' => $page,
                'topicUrl' => fn (string $slug) => route('docs.share', [$link->token, $slug]),
                'shareMode' => true,
            ])
        @else
            <div class="max-w-md mx-auto panel-flat p-6 sm:p-8 text-center">
                <p class="font-mono text-xs uppercase tracking-[0.22em] muted">Protected</p>
                <h1 class="mt-2 font-display font-extrabold uppercase text-2xl leading-none">Access code required</h1>
                <p class="mt-3 text-sm muted">Enter the documentation access code for this shared link. This is not the admin sign-in password.</p>
            </div>
        @endif
    </main>

    {{-- Access code modal (not admin login) --}}
    @unless ($unlocked)
        <div class="overlay" aria-hidden="true"></div>
        <div class="dialog-card settings-modal" role="dialog" aria-modal="true" aria-labelledby="doc-access-title">
            <div class="brand-bar h-1.5 shrink-0"></div>
            <div class="flex items-start justify-between gap-3 p-5 border-b line">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.22em] muted">Shared link</p>
                    <h2 id="doc-access-title" class="font-display font-extrabold uppercase text-xl leading-none">Enter access code</h2>
                </div>
            </div>
            <form method="POST" action="{{ route('docs.share.unlock', $link->token) }}" class="p-5 space-y-4">
                @csrf
                <label class="block">
                    <span class="a-label">Access code</span>
                    <input class="a-field font-mono" type="text" name="code" value="{{ old('code') }}" required maxlength="100" autocomplete="off" spellcheck="false" autofocus @error('code') aria-invalid="true" @enderror />
                </label>
                @error('code') <p class="a-error">{{ $message }}</p> @enderror
                <button type="submit" class="btn btn-primary cut w-full">Unlock documentation</button>
                <p class="text-xs muted text-center">Ask the person who shared this link for the code.</p>
            </form>
        </div>
    @endunless

    @include('partials.error-modal')
</body>
</html>
