{{-- Single Filter dropdown (all breakpoints). Needs productFilter Alpine scope. --}}
@php
    $filterOptions = ['all' => 'All'] + $categories->mapWithKeys(fn ($c) => [$c->slug => $c->name])->all();
@endphp

<div class="relative max-w-md" @click.outside="open = false">
    <button type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-haspopup="listbox"
            aria-controls="product-filter-menu"
            class="w-full sm:w-auto min-w-[14rem] inline-flex items-center justify-between gap-3 border border-white/15 bg-ink-900 text-white px-4 py-3 font-bold uppercase tracking-wider text-xs transition hover:border-brand-500">
        <span class="inline-flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M7 12h10M10 18h4"/>
            </svg>
            Filter
        </span>
        <span class="inline-flex items-center gap-2 min-w-0">
            <span class="text-brand-400 normal-case tracking-normal font-semibold truncate max-w-[12rem] sm:max-w-[16rem]" x-text="activeLabel()">All</span>
            <svg class="w-3.5 h-3.5 shrink-0 text-steel-400 transition" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
            </svg>
        </span>
    </button>

    <div id="product-filter-menu"
         x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         role="listbox"
         aria-label="Filter by category"
         class="absolute left-0 right-0 sm:right-auto sm:min-w-[20rem] z-40 mt-2 max-h-[min(22rem,70svh)] overflow-y-auto border border-white/10 bg-ink-900 shadow-xl p-1.5">
        @foreach ($filterOptions as $value => $label)
            <button type="button"
                    role="option"
                    @click="select('{{ $value }}')"
                    :aria-selected="(active === '{{ $value }}').toString()"
                    class="w-full text-left px-3 py-2.5 font-bold uppercase tracking-wider text-[11px] border transition"
                    :class="active === '{{ $value }}'
                        ? 'bg-brand-600 border-brand-600 text-white'
                        : 'bg-transparent border-transparent text-white hover:bg-ink-800 hover:border-white/10'">
                {{ $label }}
            </button>
        @endforeach
    </div>
</div>
