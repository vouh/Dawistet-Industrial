{{-- Category filter: desktop tab row; mobile Filter button + modal. Needs productFilter Alpine scope. --}}
@php
    $filterOptions = ['all' => 'All'] + $categories->mapWithKeys(fn ($c) => [$c->slug => $c->name])->all();
@endphp

{{-- Mobile: one Filter button --}}
<div class="sm:hidden">
    <button type="button" @click="open = true"
            class="w-full inline-flex items-center justify-between gap-3 border border-white/15 bg-ink-900 text-white px-4 py-3 font-bold uppercase tracking-wider text-xs">
        <span class="inline-flex items-center gap-2">
            <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10M10 18h4"/>
            </svg>
            Filter
        </span>
        <span class="text-brand-400 normal-case tracking-normal font-semibold truncate max-w-[55%]" x-text="activeLabel()">All</span>
    </button>
</div>

{{-- Desktop: full tab list --}}
<div class="hidden sm:flex flex-wrap gap-2" role="tablist" aria-label="Filter products">
    @foreach ($filterOptions as $value => $label)
        <button type="button" role="tab" @click="select('{{ $value }}')" :aria-selected="active === '{{ $value }}'"
                class="tab-btn border border-white/15 bg-ink-900 text-white px-3 sm:px-4 py-2.5 font-bold uppercase tracking-wider text-[11px] sm:text-xs transition">{{ $label }}</button>
    @endforeach
</div>

{{-- Mobile filter modal --}}
<div x-show="open" x-cloak class="sm:hidden fixed inset-0 z-50" role="dialog" aria-modal="true" aria-labelledby="product-filter-title">
    <div class="absolute inset-0 bg-ink-950/70 backdrop-blur-sm" @click="open = false"></div>
    <div class="absolute inset-x-0 bottom-0 max-h-[80svh] overflow-y-auto bg-ink-900 border-t border-white/10 p-5 pb-8"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-y-full"
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         @click.stop>
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 id="product-filter-title" class="font-display font-extrabold uppercase text-xl text-white">Filter by category</h2>
            <button type="button" @click="open = false" class="w-10 h-10 grid place-items-center border border-white/20 text-white" aria-label="Close filter">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
        <div class="grid gap-2">
            @foreach ($filterOptions as $value => $label)
                <button type="button" @click="select('{{ $value }}')"
                        class="w-full text-left px-4 py-3.5 font-bold uppercase tracking-wider text-sm border transition"
                        :class="active === '{{ $value }}'
                            ? 'bg-brand-600 border-brand-600 text-white'
                            : 'bg-ink-950 border-white/10 text-white hover:border-brand-500'">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>
</div>
