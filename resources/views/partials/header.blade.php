@php($phoneIntl = config('site.phone_intl'))
@php($phoneTeamIntl = config('site.phone_team_intl'))
{{-- The mobile menu sits outside <header>: the header's backdrop-filter would otherwise trap the fixed overlay. --}}
<div x-data="siteHeader" @keydown.escape.window="menuOpen = false">
<header :class="{ scrolled: scrolled }" class="site-header fixed top-0 inset-x-0 z-50 border-b border-transparent transition-all duration-300">
    <div class="hidden md:block border-b border-white/5 bg-ink-950/60">
        <div class="max-w-7xl mx-auto px-6 h-7 flex items-center justify-between font-sans text-xs font-medium text-steel-200">
            <span>Thermal · Refractory · Acoustic · Installation</span>
            <span class="flex gap-5">
                <a href="tel:+{{ $phoneTeamIntl }}" class="hover:text-brand-300" title="Talk to our team">☎ {{ config('site.phone_team') }}</a>
                <a href="tel:+{{ $phoneIntl }}" class="hover:text-brand-300">☎ {{ config('site.phone') }}</a>
                <a href="mailto:{{ config('site.email') }}" class="hover:text-brand-300">✉ {{ config('site.email') }}</a>
            </span>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-14 sm:h-16 flex items-center justify-between gap-3 lg:gap-6">
        <x-logo size="sm" />
        <nav class="hidden lg:flex items-center gap-4 xl:gap-6" aria-label="Primary">
            @foreach (config('site.nav') as $route => $label)
                <a href="{{ route($route) }}" @class(['nav-link text-xs xl:text-sm font-semibold uppercase tracking-wider text-steel-300 hover:text-white transition', 'active' => request()->routeIs($route, $route.'.*')])>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-2">
            <button type="button" @click="toggleTheme()" class="theme-btn hidden sm:grid w-9 h-9 place-items-center border border-white/15 text-white hover:border-brand-500 transition" aria-label="Toggle light / dark theme" title="Toggle light / dark theme">
                <svg class="i-sun w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                <svg class="i-moon w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
            </button>
            <button type="button" @click="$dispatch('open-search')" class="w-9 h-9 grid place-items-center border border-white/15 text-white hover:border-brand-500 transition" aria-label="Search the site" title="Search">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            </button>
            <a href="{{ route('contact') }}#quote" class="btn-primary hidden sm:inline-flex items-center gap-2 font-bold uppercase tracking-wider text-xs px-3 xl:px-4 py-2 cut-corner-sm transition-colors">
                Request Quote <span aria-hidden="true">→</span>
            </a>
            <button type="button" @click="menuOpen = true" class="lg:hidden w-9 h-9 grid place-items-center border border-white/15 text-white" aria-label="Open menu" :aria-expanded="menuOpen" aria-controls="mobile-menu">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M10 17h10"/></svg>
            </button>
        </div>
    </div>
</header>

    {{-- Mobile menu --}}
    <div id="mobile-menu" x-show="menuOpen" x-cloak x-transition.opacity.duration.300ms
         class="lg:hidden fixed inset-0 bg-ink-950 z-50 flex flex-col">
        <div class="px-4 sm:px-6 h-20 flex items-center justify-between border-b border-white/10">
            <x-logo />
            <button type="button" @click="menuOpen = false" class="w-11 h-11 grid place-items-center border border-white/15 text-white" aria-label="Close menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <nav class="px-6 pt-6 flex-1 overflow-y-auto" aria-label="Mobile">
            @foreach (config('site.nav') as $route => $label)
                <a href="{{ route($route) }}" class="flex items-baseline gap-4 py-3 border-b border-white/10 group">
                    <span @class(['font-display text-4xl font-extrabold uppercase group-hover:text-brand-400 transition', request()->routeIs($route, $route.'.*') ? 'text-brand-400' : 'text-white'])>{{ $label }}</span>
                </a>
            @endforeach
        </nav>
        <div class="p-6 border-t border-white/10 space-y-3">
            <button type="button" @click="toggleTheme()" class="theme-btn sm:hidden w-full flex items-center justify-center gap-3 border border-white/15 text-white py-3 font-semibold">
                <svg class="i-sun w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                <svg class="i-moon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
                Light / dark theme
            </button>
            <a href="{{ route('contact') }}#quote" class="btn-primary block text-center font-bold uppercase tracking-wider py-4">Request a Quote</a>
        </div>
    </div>

    {{-- Site search: blurred overlay with live suggestions --}}
    <div x-data="siteSearch(@js(route('search.suggest')))" @open-search.window="show()" @keydown.escape.window="close()">
        <div x-show="open" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-[60] bg-ink-950/60 backdrop-blur-md" @click="close()"></div>
        <div x-show="open" x-cloak x-transition.duration.200ms class="keep-dark fixed inset-x-0 top-0 z-[61] px-4 pt-20 sm:pt-28 pointer-events-none" role="dialog" aria-modal="true" aria-label="Search the site">
            <div class="max-w-2xl mx-auto pointer-events-auto">
                <div class="flex items-center gap-3 bg-ink-900 border border-white/15 shadow-2xl px-4 sm:px-5">
                    <svg class="w-5 h-5 shrink-0 text-steel-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                    <input x-ref="input" x-model="q" @input="search()" @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)" @keydown.enter.prevent="go()"
                           type="search" maxlength="100" autocomplete="off" spellcheck="false" placeholder="Search products, services, pages…"
                           class="flex-1 min-w-0 bg-transparent py-4 sm:py-5 text-base sm:text-lg text-white placeholder:text-steel-400 focus:outline-none"
                           role="combobox" aria-autocomplete="list" aria-controls="search-results" :aria-expanded="(results.length > 0).toString()"
                           :aria-activedescendant="active >= 0 ? 'search-result-' + active : null" />
                    <button type="button" @click="close()" class="shrink-0 text-xs font-mono uppercase tracking-widest text-steel-400 hover:text-white border border-white/15 px-2 py-1" aria-label="Close search">Esc</button>
                </div>

                <div x-show="q.trim().length >= 2" class="mt-2 bg-ink-900 border border-white/15 shadow-2xl max-h-[60vh] overflow-y-auto">
                    <ul id="search-results" x-ref="list" role="listbox" x-show="results.length">
                        <template x-for="(hit, i) in results" :key="hit.url">
                            <li :id="'search-result-' + i" role="option" :aria-selected="(i === active).toString()">
                                <a :href="hit.url" @mouseenter="active = i" class="flex items-center gap-3 px-4 py-3 border-b border-white/5 transition" :class="i === active ? 'bg-brand-600/25' : 'hover:bg-white/5'">
                                    <span class="w-10 h-10 shrink-0 grid place-items-center bg-ink-800 overflow-hidden">
                                        <template x-if="hit.image"><img :src="hit.image" alt="" class="w-full h-full object-cover" loading="lazy" /></template>
                                        <template x-if="!hit.image">
                                            <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                        </template>
                                    </span>
                                    <span class="flex-1 min-w-0">
                                        <span class="block font-semibold text-white truncate" x-text="hit.label"></span>
                                        <span x-show="hit.sub" class="block text-sm text-steel-400 truncate" x-text="hit.sub"></span>
                                    </span>
                                    <span class="shrink-0 font-mono text-xs uppercase tracking-widest text-brand-300" x-text="hit.type"></span>
                                </a>
                            </li>
                        </template>
                    </ul>
                    <p x-show="loading && !results.length" class="px-4 py-4 text-sm text-steel-400">Searching…</p>
                    <p x-show="!loading && !results.length" class="px-4 py-4 text-sm text-steel-400">No matches. Try another word, or <a href="{{ route('contact') }}#quote" class="text-brand-300 underline">ask us directly</a>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
