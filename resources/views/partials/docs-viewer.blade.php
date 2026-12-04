{{-- How-to shell: fetches JSON from $dataUrl and renders left topics + right HTML. --}}
<div class="docs-shell" x-data="howtoViewer(@js($dataUrl))" x-cloak>
    <template x-if="loading">
        <div class="panel-flat p-10 text-center muted">Loading how-to…</div>
    </template>

    <template x-if="!loading && error">
        <div class="panel-flat p-8 text-center">
            <p class="font-display font-extrabold uppercase text-xl" x-text="error"></p>
            <button type="button" class="btn btn-ghost mt-4" @click="loading = true; error = ''; init()">Try again</button>
        </div>
    </template>

    <template x-if="!loading && !error">
        <div class="flex flex-col lg:flex-row gap-4 lg:gap-6 min-h-[60vh]">
            <aside class="lg:w-[320px] shrink-0">
                <div class="lg:hidden mb-3">
                    <button type="button" class="btn btn-ghost w-full justify-between" @click="topicOpen = !topicOpen" :aria-expanded="topicOpen.toString()">
                        <span class="truncate" x-text="active?.title || 'Topics'"></span>
                        <svg class="w-4 h-4 shrink-0 transition" :class="topicOpen && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                </div>

                <nav class="docs-nav panel-flat p-3 space-y-4" :class="{ 'hidden lg:block': !topicOpen }" aria-label="How-to topics">
                    <template x-for="[group, items] in groups" :key="group">
                        <div>
                            <p class="px-2 mb-2 font-mono text-[10px] uppercase tracking-[0.22em] muted" x-text="group"></p>
                            <ul class="space-y-1">
                                <template x-for="item in items" :key="item.id">
                                    <li>
                                        <button type="button"
                                                class="docs-topic w-full flex items-start gap-3 p-2.5 border transition text-left"
                                                :class="activeId === item.id
                                                    ? 'border-[var(--brand)] bg-[var(--panel-2)]'
                                                    : 'border-transparent hover:border-[var(--line)] hover:bg-[var(--panel-2)]'"
                                                :aria-current="activeId === item.id ? 'page' : 'false'"
                                                @click="select(item.id)">
                                            <span class="docs-topic-icon grid place-items-center w-10 h-10 shrink-0 border line bg-[var(--panel)] font-display font-extrabold text-sm uppercase"
                                                  x-text="(item.title || '?').charAt(0)"></span>
                                            <span class="min-w-0">
                                                <span class="block text-sm font-semibold leading-snug" x-text="item.title"></span>
                                                <span class="mt-0.5 block text-xs muted line-clamp-2" x-text="item.summary"></span>
                                            </span>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </div>
                    </template>
                </nav>
            </aside>

            <article class="flex-1 min-w-0 panel-flat p-5 sm:p-8">
                <template x-if="active">
                    <div>
                        <p class="font-mono text-[10px] uppercase tracking-[0.22em] muted" x-text="active.group"></p>
                        <h1 class="mt-1 font-display font-extrabold uppercase text-2xl sm:text-3xl leading-none" x-text="active.title"></h1>
                        <div class="docs-prose mt-5" x-html="active.html"></div>
                    </div>
                </template>
                <template x-if="!active">
                    <p class="muted">Select a topic.</p>
                </template>
            </article>
        </div>
    </template>
</div>
