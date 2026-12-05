{{-- Catalogue product card: image, name, Order / Learn more / Quote / WhatsApp. Description lives on the details page. --}}
@php
    $wa = 'https://wa.me/'.config('site.phone_intl').'?text='.rawurlencode("Hi Dawistet, I'm interested in {$product->name}.");
@endphp
<article @if (! empty($filterable)) x-show="shows('{{ $product->category?->slug }}')" @endif
         class="{{ $cardClass ?? 'tm-card tm-panel' }} group flex flex-col bg-ink-900 border border-white/10 hover:border-brand-500 transition">
    <a href="{{ $product->url() }}" class="keep-dark relative block aspect-square overflow-hidden bg-white" tabindex="-1" aria-hidden="true">
        @if ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-cover transition duration-500 group-hover:scale-105" loading="lazy" decoding="async" />
        @else
            <span class="absolute inset-0 grid place-items-center font-display font-extrabold uppercase text-ink-950/10 text-center px-3 text-lg">{{ $product->name }}</span>
        @endif
        @if ($product->is_hot)
            <span class="absolute top-2 left-2 bg-red-600 text-white px-2 py-0.5 font-bold uppercase text-[10px] tracking-wider">Hot</span>
        @elseif (! empty($showNew))
            <span class="absolute top-2 left-2 bg-brand-600 text-white px-2 py-0.5 font-bold uppercase text-[10px] tracking-wider">New</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-3 sm:p-4">
        <h3 class="tm-title shop-title font-semibold text-sm sm:text-base text-white leading-snug line-clamp-2">
            <a href="{{ $product->url() }}" class="hover:text-brand-400 transition">{{ $product->name }}</a>
        </h3>
        <div class="mt-auto pt-3 grid grid-cols-2 gap-1.5">
            <button type="button"
                    @click="$store.order.open(@js(['id' => $product->id, 'name' => $product->name, 'price_label' => $product->price_label]))"
                    class="btn-primary px-1.5 py-2 font-semibold text-[11px] sm:text-xs leading-tight">Order</button>
            <a href="{{ $product->url() }}"
               class="inline-flex items-center justify-center border border-white/15 hover:border-brand-500 text-white px-1.5 py-2 font-semibold text-[11px] sm:text-xs leading-tight transition">Learn more</a>
            <a href="{{ route('contact', ['product' => $product->name]) }}#quote"
               class="inline-flex items-center justify-center border border-white/15 hover:border-brand-500 text-white px-1.5 py-2 font-semibold text-[11px] sm:text-xs leading-tight transition">Quote</a>
            <a href="{{ $wa }}" target="_blank" rel="noopener"
               class="inline-flex items-center justify-center border border-[#25D366]/40 hover:border-[#25D366] text-white px-1.5 py-2 font-semibold text-[11px] sm:text-xs leading-tight transition">WhatsApp</a>
        </div>
    </div>
</article>
