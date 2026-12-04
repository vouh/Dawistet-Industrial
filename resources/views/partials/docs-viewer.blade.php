{{-- Expects: $catalog, $page, $topicUrl (callable slug => url), optional $shareMode --}}
@php
    $groups = $catalog->groupBy('group');
@endphp

<div class="docs-shell" x-data="{ topicOpen: false }">
    <div class="flex flex-col lg:flex-row gap-4 lg:gap-6 min-h-[60vh]">
        {{-- Left: topic list --}}
        <aside class="lg:w-[320px] shrink-0">
            <div class="lg:hidden mb-3">
                <button type="button" class="btn btn-ghost w-full justify-between" @click="topicOpen = !topicOpen" :aria-expanded="topicOpen.toString()">
                    <span class="truncate">{{ $page['title'] ?? 'Topics' }}</span>
                    <svg class="w-4 h-4 shrink-0 transition" :class="topicOpen && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                </button>
            </div>

            <nav class="docs-nav panel-flat p-3 space-y-4" :class="{ 'hidden lg:block': !topicOpen }" aria-label="Documentation topics">
                @foreach ($groups as $group => $items)
                    <div>
                        <p class="px-2 mb-2 font-mono text-[10px] uppercase tracking-[0.22em] muted">{{ $group }}</p>
                        <ul class="space-y-1">
                            @foreach ($items as $item)
                                @php($active = ($page['slug'] ?? null) === $item['slug'])
                                <li>
                                    <a href="{{ $topicUrl($item['slug']) }}"
                                       @class([
                                           'docs-topic flex items-start gap-3 p-2.5 border transition',
                                           'border-[var(--brand)] bg-[var(--panel-2)]' => $active,
                                           'border-transparent hover:border-[var(--line)] hover:bg-[var(--panel-2)]' => ! $active,
                                       ])
                                       @if ($active) aria-current="page" @endif
                                       @click="topicOpen = false">
                                        <span class="docs-topic-icon grid place-items-center w-10 h-10 shrink-0 border line bg-[var(--panel)]">
                                            @include('partials.docs-icon', ['icon' => $item['icon'], 'class' => 'w-5 h-5'])
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-semibold leading-snug">{{ $item['title'] }}</span>
                                            <span class="mt-0.5 block text-xs muted line-clamp-2">{{ $item['summary'] }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        </aside>

        {{-- Right: content --}}
        <article class="flex-1 min-w-0 panel-flat p-5 sm:p-8">
            @if ($page)
                <p class="font-mono text-[10px] uppercase tracking-[0.22em] muted">{{ $page['group'] }}</p>
                <div class="docs-prose mt-3">
                    {!! $page['html'] !!}
                </div>
            @else
                <p class="muted">Select a topic.</p>
            @endif
        </article>
    </div>
</div>
