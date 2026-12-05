<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>{{ $topic['title'] }} | {{ $catalog['title'] ?? 'Dawistet Docs' }}</title>
    @include('partials.theme-init')
    @vite(['resources/css/docs.css'])
    @include('partials.admin-ping')
</head>
<body class="docs-body">
    <div class="docs-app"
         x-data="{
            mobileOpen: true,
            collapsed: false,
            toggleCollapse() { this.collapsed = !this.collapsed; },
            dark: document.documentElement.classList.contains('dark'),
            toggleTheme() {
                this.dark = !this.dark;
                document.documentElement.classList.toggle('dark', this.dark);
                document.documentElement.classList.toggle('light', !this.dark);
                try { localStorage.setItem('dawistet_theme', this.dark ? 'dark' : 'light'); } catch (e) {}
            }
         }"
         :class="{ 'docs-nav-collapsed': collapsed }">
        <header class="docs-top">
            <div class="docs-top-inner">
                <button type="button"
                        class="docs-icon-btn docs-collapse-btn"
                        @click="toggleCollapse()"
                        :aria-expanded="(!collapsed).toString()"
                        :aria-label="collapsed ? 'Show sidebar' : 'Hide sidebar'"
                        :title="collapsed ? 'Show sidebar' : 'Hide sidebar'">
                    <svg x-show="!collapsed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h10M4 18h16"/><path d="M19 9l-3 3 3 3"/></svg>
                    <svg x-show="collapsed" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/><path d="M14 9l3 3-3 3"/></svg>
                </button>

                <a href="{{ ($shareMode ?? false)
                        ? route('docs.share', $shareToken)
                        : route('documentation.show', [$sessionTicket, $topic['id']]) }}"
                   class="docs-brand">
                    <img src="{{ asset('images/logo-emblem-240.webp') }}" alt="" class="docs-brand-mark" width="32" height="32" />
                    <span class="docs-brand-text"><span>Dawistet</span> Docs</span>
                </a>

                <div class="docs-top-actions">
                    <button type="button"
                            class="docs-icon-btn"
                            @click="toggleTheme()"
                            :aria-label="dark ? 'Switch to light theme' : 'Switch to dark theme'"
                            :title="dark ? 'Switch to light theme' : 'Switch to dark theme'">
                        <svg x-show="dark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                        <svg x-show="!dark" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
                    </button>
                    @if ($shareMode ?? false)
                        <span class="docs-pill" style="cursor:default;opacity:.85">Shared access</span>
                    @else
                        <a class="docs-pill docs-pill-primary" href="{{ route('home') }}" target="_blank" rel="noopener">Live site</a>
                    @endif
                </div>
            </div>
        </header>

        <div class="docs-layout">
            <button type="button" class="docs-mobile-toggle" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()">
                <span x-text="mobileOpen ? 'Hide topics' : 'Browse topics'"></span>
                <span class="docs-mobile-current">{{ $topic['title'] }}</span>
            </button>

            <aside class="docs-sidebar" :class="{ 'is-open': mobileOpen }" aria-label="Documentation topics">
                <div class="docs-sidebar-head">
                    <p class="docs-sidebar-kicker">Topics</p>
                    <button type="button"
                            class="docs-icon-btn docs-sidebar-collapse"
                            @click="toggleCollapse()"
                            aria-label="Collapse sidebar"
                            title="Collapse sidebar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
                    </button>
                </div>

                <nav class="docs-sidebar-nav">
                    @foreach ($groups as $group)
                        <div class="docs-group">
                            <p class="docs-group-label">{{ $group['label'] }}</p>
                            <ul class="docs-nav-list">
                                @foreach ($group['topics'] as $item)
                                    @php
                                        $href = ($shareMode ?? false)
                                            ? route('docs.share.topic', [$shareToken, $item['id']])
                                            : route('documentation.show', [$sessionTicket, $item['id']]);
                                    @endphp
                                    <li>
                                        <a href="{{ $href }}"
                                           class="docs-nav-link {{ $item['id'] === $topic['id'] ? 'is-active' : '' }}"
                                           @if ($item['id'] === $topic['id']) aria-current="page" @endif
                                           @click="mobileOpen = false">
                                            <span class="docs-nav-title">{{ $item['title'] }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </nav>
            </aside>

            <main class="docs-main">
                <p class="docs-crumb">{{ $topic['group'] ?? '' }}</p>
                <h1 class="docs-title">{{ $topic['title'] }}</h1>
                @if (!empty($topic['summary']))
                    <p class="docs-lead">{{ $topic['summary'] }}</p>
                @endif
                <article class="docs-prose">
                    {!! $html !!}
                </article>
                <p class="docs-footer-note">
                    Source files live in <code>documentation/</code>. Updates ship with the next deploy.
                </p>
            </main>
        </div>
    </div>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</body>
</html>
