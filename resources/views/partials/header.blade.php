@php($phoneIntl = config('site.phone_intl'))
{{-- The mobile menu sits outside <header>: the header's backdrop-filter would otherwise trap the fixed overlay. --}}
<div x-data="siteHeader" @keydown.escape.window="menuOpen = false">
<header :class="{ scrolled: scrolled }" class="site-header fixed top-0 inset-x-0 z-50 border-b border-transparent transition-all duration-300">
    <div class="hidden md:block border-b border-white/5 bg-ink-950/60">
        <div class="max-w-7xl mx-auto px-6 h-9 flex items-center justify-between font-mono text-[11px] uppercase tracking-widest text-steel-400">
            <span>Thermal · Refractory · Acoustic · Installation</span>
            <span class="flex gap-6">
                <a href="tel:+{{ $phoneIntl }}" class="hover:text-molten-400">☎ {{ config('site.phone') }}</a>
                <a href="mailto:{{ config('site.email') }}" class="hover:text-molten-400">✉ {{ config('site.email') }}</a>
            </span>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-6">
        <x-logo />
        <nav class="hidden lg:flex items-center gap-8" aria-label="Primary">
            @foreach (config('site.nav') as $route => $label)
                <a href="{{ route($route) }}" @class(['nav-link text-sm font-semibold uppercase tracking-widest text-steel-300 hover:text-white transition', 'active' => request()->routeIs($route)])>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-3">
            <button type="button" @click="toggleTheme()" class="theme-btn w-11 h-11 grid place-items-center border border-white/15 text-white hover:border-molten-500 transition" aria-label="Toggle light / dark theme" title="Toggle light / dark theme">
                <svg class="i-sun w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                <svg class="i-moon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
            </button>
            <a href="{{ route('contact') }}#quote" class="btn-molten hidden sm:inline-flex items-center gap-2 bg-molten-500 text-ink-950 font-bold uppercase tracking-wider text-sm px-5 py-3 cut-corner-sm transition-colors">
                Request Quote <span aria-hidden="true">→</span>
            </a>
            <button type="button" @click="menuOpen = true" class="lg:hidden w-11 h-11 grid place-items-center border border-white/15 text-white" aria-label="Open menu" :aria-expanded="menuOpen" aria-controls="mobile-menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M10 17h10"/></svg>
            </button>
        </div>
    </div>
</header>

    {{-- Mobile menu --}}
    <div id="mobile-menu" x-show="menuOpen" x-cloak x-transition.opacity.duration.300ms
         class="lg:hidden fixed inset-0 bg-ink-950 grid-bg z-50 flex flex-col">
        <div class="px-4 sm:px-6 h-20 flex items-center justify-between border-b border-white/10">
            <x-logo />
            <button type="button" @click="menuOpen = false" class="w-11 h-11 grid place-items-center border border-white/15 text-white" aria-label="Close menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <nav class="px-6 pt-6 flex-1 overflow-y-auto" aria-label="Mobile">
            @foreach (config('site.nav') as $route => $label)
                <a href="{{ route($route) }}" class="flex items-baseline gap-4 py-3 border-b border-white/10 group">
                    <span class="font-mono text-xs text-molten-500">0{{ $loop->iteration }}</span>
                    <span @class(['font-display text-5xl font-extrabold uppercase group-hover:text-molten-500 transition', request()->routeIs($route) ? 'text-molten-500' : 'text-white'])>{{ $label }}</span>
                </a>
            @endforeach
        </nav>
        <div class="p-6 border-t border-white/10">
            <a href="{{ route('contact') }}#quote" class="block text-center bg-molten-500 text-ink-950 font-bold uppercase tracking-wider py-4">Request a Quote</a>
        </div>
    </div>
</div>
