@props(['title', 'section'])
@php
    $flash = session('status') ? ['text' => session('status'), 'kind' => 'ok'] : null;
    $newEnquiries = \App\Models\Enquiry::where('status', 'new')->count();
    $nav = [
        ['admin.dashboard', 'Overview', '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>', null],
        ['admin.products.index', 'Products', '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>', null],
        ['admin.enquiries.index', 'Enquiries', '<path d="M4 4h16v16H4z"/><path d="M4 7l8 6 8-6"/>', $newEnquiries ?: null],
        ['admin.quotes.index', 'Quotes', '<path d="M14 3H6v18h12V7z"/><path d="M14 3v4h4M9 13h6M9 17h6"/>', null],
        ['admin.orders.index', 'Orders', '<path d="M3 3h2l2.4 12h11l2-8H6"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>', null],
    ];
    $hour = now()->hour; // app timezone: Africa/Nairobi
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $firstName = strtok(auth()->user()->name, ' ');
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>{{ $title }} | Dawistet Admin</title>
    @include('partials.theme-init')
    {{-- Restore a collapsed sidebar before first paint. --}}
    <script>try { if (localStorage.getItem('dawistet_sidebar') === 'collapsed') document.documentElement.classList.add('sb-collapsed'); } catch (e) {}</script>
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="font-sans min-h-screen" x-data="adminShell(@js($flash))" @notify.window="notify($event.detail.text, $event.detail.kind)" @keydown.escape.window="sidebarOpen = false" @keydown.window="focusSearch($event)">

    {{-- SIDEBAR --}}
    <aside class="sidebar fixed inset-y-0 left-0 z-50 w-72 flex flex-col panel-flat border-y-0! border-l-0!" :class="{ open: sidebarOpen }">
        <div class="hazard h-1.5"></div>
        <div class="p-6 flex items-center justify-between">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="grid place-items-center w-11 h-11 bg-molten-500 text-ink-950 font-display font-extrabold text-2xl cut">D</span>
                <span class="leading-none">
                    <span class="block font-mono text-[10px] tracking-[0.3em] uppercase muted">Admin panel</span>
                    <span class="block font-display font-extrabold text-2xl uppercase mt-1">Dawistet<span class="text-molten-500">.</span></span>
                </span>
            </a>
            <button type="button" class="icon-btn lg:hidden" @click="sidebarOpen = false" aria-label="Close menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3" aria-label="Admin">
            <p class="px-4 pt-4 pb-3 font-mono text-[10px] uppercase tracking-[0.3em] muted">Main menu</p>
            @foreach ($nav as [$route, $label, $icon, $badge])
                @php($active = request()->routeIs(str_replace('.index', '.*', $route)))
                <a href="{{ route($route) }}" @class(['nav-item', 'active' => $active]) @if ($active) aria-current="page" @endif>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">{!! $icon !!}</svg>
                    {{ $label }}
                    @if ($badge)<span class="ml-auto font-mono text-xs text-molten-500">{{ $badge }}</span>@endif
                </a>
            @endforeach
        </nav>

        <div class="p-4 space-y-3 border-t line">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-ghost w-full justify-between">View live site <span>↗</span></a>
            <div class="p-4 panel-2">
                <p class="font-mono text-[10px] uppercase tracking-[0.2em] muted">Logged in as</p>
                <p class="mt-1 font-semibold break-all">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-ghost w-full">Sign out</button>
            </form>
        </div>
    </aside>
    <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false" class="overlay lg:hidden z-40!"></div>

    {{-- MAIN --}}
    <div class="main-wrap">
        <header class="sticky top-0 z-30 border-b line header-bar">
            <div class="px-4 sm:px-8 h-[72px] flex items-center gap-3 sm:gap-4">
                <button type="button" class="icon-btn shrink-0" @click="toggleSidebar()" aria-label="Toggle side panel" title="Toggle side panel">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="1.5"/><path d="M9 4v16"/></svg>
                </button>
                <div class="min-w-0">
                    <p class="font-display font-extrabold uppercase text-xl sm:text-2xl leading-none truncate">{{ $greeting }}, <span class="text-molten-500">{{ $firstName }}</span></p>
                    <h1 class="mt-1 font-mono text-[11px] uppercase tracking-widest muted truncate">{{ $section }}</h1>
                </div>

                <form method="GET" action="{{ route('admin.search') }}" role="search" class="relative ml-auto hidden md:block w-full max-w-sm">
                    <label for="admin-search" class="sr-only">Search the admin</label>
                    <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 muted pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input id="admin-search" name="q" type="search" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" x-ref="search"
                           class="a-field pl-10! pr-10!" placeholder="Search products, enquiries, quotes, orders…" autocomplete="off" />
                    <kbd class="absolute right-3 top-1/2 -translate-y-1/2 font-mono text-[10px] muted border line px-1.5 py-0.5 pointer-events-none" aria-hidden="true">/</kbd>
                </form>

                <div class="flex items-center gap-2 ml-auto md:ml-0">
                    <a href="{{ route('admin.search') }}" class="icon-btn md:hidden" aria-label="Search">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    </a>
                    <x-admin.theme-toggle />
                </div>
            </div>
        </header>

        <main class="px-4 sm:px-8 py-8 sm:py-10 max-w-[1400px]">
            {{ $slot }}
        </main>
    </div>

    {{ $overlays ?? '' }}

    {{-- TOAST --}}
    <div class="fixed bottom-5 inset-x-0 px-4 lg:px-6 flex justify-center lg:justify-end z-[80] pointer-events-none"
         x-show="toast.show" x-cloak
         x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-full opacity-0"
         x-transition:leave="transition duration-200" x-transition:leave-end="translate-y-full opacity-0">
        <div class="panel flex items-center gap-3 px-5 py-4 min-w-[260px]" role="status" aria-live="polite">
            <span class="w-2.5 h-2.5 rounded-full" :style="`background:var(--${toast.kind === 'error' ? 'danger' : toast.kind === 'ok' ? 'ok' : 'molten'})`"></span>
            <p class="font-semibold" x-text="toast.text"></p>
        </div>
    </div>
</body>
</html>
