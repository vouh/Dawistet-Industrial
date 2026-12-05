@props(['title', 'section'])
@php
    $flash = match (true) {
        (bool) session('error') => ['text' => session('error'), 'kind' => 'error'],
        (bool) session('status') => ['text' => session('status'), 'kind' => 'ok'],
        default => null,
    };
    $newEnquiries = \App\Models\Enquiry::where('status', 'new')->count();
    $newWebOrders = \App\Models\Order::where('source', 'website')->where('status', 'pending')->count();
    $nav = [
        ['admin.dashboard', 'Overview', '<rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/>', null],
        ['admin.products.index', 'Products', '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>', null],
        ['admin.services.index', 'Services', '<path d="M14.7 6.3a4 4 0 00-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 005.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>', null],
        ['admin.projects.index', 'Projects', '<rect x="3" y="3" width="18" height="18"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>', null],
        ['admin.enquiries.index', 'Enquiries', '<path d="M4 4h16v16H4z"/><path d="M4 7l8 6 8-6"/>', $newEnquiries ?: null],
        ['admin.orders.index', 'Orders', '<path d="M3 3h2l2.4 12h11l2-8H6"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/>', $newWebOrders ?: null],
        ['admin.settings', 'Settings', '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 00.3 1.8l.1.1a2 2 0 11-2.8 2.8l-.1-.1a1.7 1.7 0 00-1.8-.3 1.7 1.7 0 00-1 1.5V21a2 2 0 11-4 0v-.1a1.7 1.7 0 00-1.1-1.5 1.7 1.7 0 00-1.8.3l-.1.1a2 2 0 11-2.8-2.8l.1-.1a1.7 1.7 0 00.3-1.8 1.7 1.7 0 00-1.5-1H3a2 2 0 110-4h.1a1.7 1.7 0 001.5-1.1 1.7 1.7 0 00-.3-1.8l-.1-.1a2 2 0 112.8-2.8l.1.1a1.7 1.7 0 001.8.3H9a1.7 1.7 0 001-1.5V3a2 2 0 114 0v.1a1.7 1.7 0 001 1.5 1.7 1.7 0 001.8-.3l.1-.1a2 2 0 112.8 2.8l-.1.1a1.7 1.7 0 00-.3 1.8V9a1.7 1.7 0 001.5 1H21a2 2 0 110 4h-.1a1.7 1.7 0 00-1.5 1z"/>', null],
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
    @include('partials.admin-ping')
</head>
<body class="font-sans min-h-screen" x-data="adminShell(@js($flash))" @notify.window="notify($event.detail.text, $event.detail.kind)" @keydown.escape.window="sidebarOpen = false">
    @include('partials.preloader')

    {{-- SIDEBAR --}}
    <aside class="sidebar fixed inset-y-0 left-0 z-50 w-[85vw] max-w-72 flex flex-col panel-flat border-y-0! border-l-0!" :class="{ open: sidebarOpen }">
        <div class="brand-bar h-1.5"></div>
        {{-- When collapsed (html.sb-collapsed, desktop) only icons show; .sb-text parts are hidden. --}}
        <div class="sb-head p-6 flex items-center justify-between">
            <x-logo size="sm" :href="route('admin.dashboard')" />
            <button type="button" class="icon-btn lg:hidden" @click="sidebarOpen = false" aria-label="Close menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto overflow-x-hidden px-3" aria-label="Admin">
            <p class="sb-text px-4 pt-4 pb-3 font-mono text-xs uppercase tracking-[0.3em] muted">Main menu</p>
            @foreach ($nav as [$route, $label, $icon, $badge])
                @php($active = request()->routeIs(str_replace('.index', '.*', $route)))
                <a href="{{ route($route) }}" @class(['nav-item relative', 'active' => $active]) @if ($active) aria-current="page" @endif title="{{ $label }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">{!! $icon !!}</svg>
                    <span class="sb-text">{{ $label }}</span>
                    @if ($badge)<span class="sb-badge ml-auto font-mono text-xs text-brand-400">{{ $badge }}</span>@endif
                </a>
            @endforeach
        </nav>

        <div class="sb-foot p-4 space-y-3 border-t line">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-ghost w-full justify-between" title="View live site">
                <span class="sb-text">View live site</span>
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/></svg>
            </a>
            <div class="sb-text p-4 panel-2">
                <p class="font-mono text-xs uppercase tracking-[0.2em] muted">Logged in as</p>
                <p class="mt-1 font-semibold break-all">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-ghost w-full" title="Sign out">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4h4v16h-4M10 8l-4 4 4 4M6 12h10"/></svg>
                    <span class="sb-text">Sign out</span>
                </button>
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
                    <p class="font-display font-extrabold uppercase text-base sm:text-xl lg:text-2xl leading-none truncate">{{ $greeting }}, <span class="text-brand-400">{{ $firstName }}</span></p>
                    <h1 class="mt-1 font-mono text-xs uppercase tracking-widest muted truncate">{{ $section }}</h1>
                </div>

                <form method="GET" action="{{ route('admin.search') }}" role="search" class="relative ml-auto hidden md:block w-full max-w-md"
                      x-data="adminSearch(@js(route('admin.search.suggest')))" @keydown.window="slash($event)" @click.outside="open = false">
                    <label for="admin-search" class="sr-only">Search the admin</label>
                    <svg class="w-4 h-4 absolute left-3.5 top-[1.35rem] -translate-y-1/2 muted pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input id="admin-search" name="q" type="search" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" x-ref="input" x-model="q"
                           class="a-field pl-10! pr-10!" placeholder="Search products, enquiries, orders, pages…" autocomplete="off"
                           role="combobox" aria-autocomplete="list" aria-controls="search-suggestions" :aria-expanded="open.toString()"
                           :aria-activedescendant="active >= 0 ? 'sugg-' + active : null"
                           @input.debounce.200ms="lookup()" @focus="if (groups.length) open = true"
                           @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)"
                           @keydown.enter="choose($event)" @keydown.escape="open = false" />
                    <kbd class="absolute right-3 top-[1.35rem] -translate-y-1/2 font-mono text-xs muted border line px-1.5 py-0.5 pointer-events-none" aria-hidden="true">/</kbd>

                    {{-- Suggestions --}}
                    <div id="search-suggestions" x-show="open" x-cloak x-transition.opacity.duration.150ms role="listbox"
                         class="search-pop absolute left-0 right-0 top-full mt-2 panel z-50 max-h-[70vh] overflow-y-auto">
                        <p x-show="loading && !flat.length" class="px-4 py-3 text-sm muted">Searching…</p>
                        <template x-for="group in groups" :key="group.label">
                            <div class="py-1">
                                <p class="px-4 pt-2 pb-1 font-mono text-xs uppercase tracking-widest muted" x-text="group.label"></p>
                                <template x-for="item in group.items" :key="item.i">
                                    <a :href="item.url" :id="'sugg-' + item.i" role="option" :aria-selected="(active === item.i).toString()"
                                       @mouseenter="active = item.i" :class="{ 'is-active': active === item.i }" class="sugg block px-4 py-2">
                                        <span class="block text-sm font-semibold truncate" x-html="mark(item.title)"></span>
                                        <span class="block text-xs muted truncate" x-text="item.subtitle"></span>
                                    </a>
                                </template>
                            </div>
                        </template>
                        <p x-show="!loading && q.trim().length >= 2 && !flat.length" class="px-4 py-3 text-sm muted">No matches for “<span x-text="q.trim()"></span>”.</p>
                        <button type="submit" x-show="q.trim().length >= 2" class="sugg w-full text-left px-4 py-3 border-t line text-sm font-semibold">
                            See all results for “<span x-text="q.trim()"></span>” <span aria-hidden="true">→</span>
                        </button>
                    </div>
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
            <span class="w-2.5 h-2.5 rounded-full" :style="`background:var(--${toast.kind === 'error' ? 'danger' : toast.kind === 'ok' ? 'ok' : 'brand'})`"></span>
            <p class="font-semibold" x-text="toast.text"></p>
        </div>
    </div>
    @include('partials.error-modal')
</body>
</html>
