@php
    $uses = $product->usesList();
    $orderable = $product->only(['id', 'name', 'price_label']);
@endphp
<x-layouts.site
    :title="$product->name.' | '.$product->category?->name.' — Dawistet Industrial Kenya'"
    :description="Str::limit(($product->description ?: $product->name).' Available from Dawistet Industrial in Kenya. Enquire for price and delivery.', 155)"
    :keywords="\App\Support\Seo::productKeywords($product)"
    :image="$product->image_url"
    type="product"
    :schema="[\App\Support\Seo::product($product), \App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Products' => route('products'), $product->category?->name => route('products').'#'.$product->category?->slug, $product->name => $product->url()])]">

    <div x-data="orderForm(@js(\App\Models\Product::orderFormReopen($errors)))" @keydown.escape.window="close()">
    <section class="pt-24 sm:pt-28 pb-16 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            {{-- Breadcrumb --}}
            <nav class="font-mono text-xs uppercase tracking-widest text-steel-400" aria-label="Breadcrumb">
                <a href="{{ route('products') }}" class="hover:text-brand-300">Products</a>
                <span class="mx-2 text-gold-400" aria-hidden="true">/</span>
                <a href="{{ route('products') }}#{{ $product->category?->slug }}" class="hover:text-brand-300">{{ $product->category?->name }}</a>
                <span class="mx-2 text-gold-400" aria-hidden="true">/</span>
                <span class="text-steel-300" aria-current="page">{{ $product->name }}</span>
            </nav>

            @include('partials.order-placed')

            <div class="mt-6 grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                {{-- Image --}}
                <div class="lg:col-span-7">
                    <div class="keep-dark relative aspect-square sm:aspect-[4/3] overflow-hidden bg-white border border-white/10">
                        <span class="absolute inset-0 grid place-items-center font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-6xl text-ink-950/10 text-center px-6 leading-none" aria-hidden="true">{{ $product->name }}</span>
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }} — {{ $product->category?->name }} in Kenya" class="relative img-cover" fetchpriority="high" decoding="async" />
                        @endif
                        @if ($product->is_hot)
                            <span class="absolute top-3 left-3 bg-red-600 text-white px-2.5 py-1 font-bold uppercase text-[10px] tracking-wider">Hot</span>
                        @endif
                        @if ($product->spec)
                            <span class="absolute top-3 right-3 bg-ink-950/80 backdrop-blur px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider text-steel-200">{{ $product->spec }}</span>
                        @endif
                    </div>
                </div>

                {{-- Summary + actions --}}
                <div class="lg:col-span-5 lg:sticky lg:top-24 bg-ink-900 border border-white/10 p-5 sm:p-7">
                    <p class="font-mono text-xs uppercase tracking-widest text-brand-400">{{ $product->category?->name }}</p>
                    <h1 class="mt-2 font-display font-extrabold uppercase text-[1.75rem] min-[380px]:text-3xl sm:text-4xl leading-[1.05] text-white">{{ $product->name }}</h1>
                    @if ($product->price_label)
                        <p class="mt-4 font-display font-extrabold text-2xl sm:text-3xl text-brand-400">{{ $product->price_label }}</p>
                    @endif
                    <p class="mt-4 text-steel-300 leading-relaxed">{{ $product->description }}</p>

                    <div class="mt-6 grid sm:grid-cols-2 gap-2">
                        <button type="button" @click="$store.order.open(@js($orderable))"
                                class="btn-primary inline-flex items-center justify-center gap-2 px-5 py-3.5 font-bold uppercase tracking-wider text-sm cut-corner-sm">Order <span aria-hidden="true">→</span></button>
                        <a href="{{ route('contact', ['product' => $product->name]) }}#quote"
                           class="inline-flex items-center justify-center gap-2 border border-white/25 hover:border-brand-500 text-white px-5 py-3.5 font-bold uppercase tracking-wider text-sm transition">Request quote</a>
                        <a href="https://wa.me/{{ config('site.phone_intl') }}?text={{ rawurlencode("Hi Dawistet, I'm interested in {$product->name}.") }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-2 border border-[#25D366]/40 hover:border-[#25D366] text-white px-5 py-3.5 font-bold uppercase tracking-wider text-sm transition">WhatsApp</a>
                        <a href="{{ route('products') }}#{{ $product->category?->slug }}"
                           class="inline-flex items-center justify-center gap-2 border border-white/25 hover:border-brand-500 text-white px-5 py-3.5 font-bold uppercase tracking-wider text-sm transition">More products</a>
                    </div>

                    <ul class="mt-8 pt-6 border-t border-white/10 space-y-2 text-sm text-steel-300">
                        <li class="flex gap-3"><span class="text-gold-400" aria-hidden="true">▸</span> Ratings confirmed against the manufacturer datasheet</li>
                        <li class="flex gap-3"><span class="text-gold-400" aria-hidden="true">▸</span> Supplied from stock, delivered across Kenya</li>
                        <li class="flex gap-3"><span class="text-gold-400" aria-hidden="true">▸</span> Installation by our crews available</li>
                    </ul>
                </div>
            </div>

            {{-- Details --}}
            <div class="mt-12 grid lg:grid-cols-12 gap-8">
                <div class="lg:col-span-7">
                    <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white">Typical applications</h2>
                    @if ($uses)
                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($uses as $use)
                                <li class="border border-white/15 bg-ink-900 px-3 py-1.5 text-sm text-steel-200">{{ $use }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-steel-400 text-sm">Ask our team about the right application for your site.</p>
                    @endif
                </div>
                <div class="lg:col-span-5">
                    <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white">Specification</h2>
                    <dl class="mt-4 border border-white/10 bg-ink-900 text-sm">
                        @foreach (array_filter([
                            'Category' => $product->category?->name,
                            'Rating / type' => $product->spec,
                            'High temperature' => $product->is_hot ? 'Yes' : null,
                            'Price' => $product->price_label,
                        ]) as $label => $value)
                            <div class="flex justify-between gap-6 px-4 py-3 border-b border-white/10 last:border-0">
                                <dt class="font-mono text-xs uppercase tracking-widest text-steel-400">{{ $label }}</dt>
                                <dd class="text-right font-semibold text-white">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>

            {{-- Related --}}
            @if ($related->isNotEmpty())
                <div class="mt-14">
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white">More {{ mb_strtolower($product->category?->name) }}</h2>
                        <a href="{{ route('products') }}#{{ $product->category?->slug }}" class="text-sm font-bold uppercase tracking-wider text-brand-400 hover:text-brand-300 border-b-2 border-gold-400 pb-0.5">View all →</a>
                    </div>
                    <div class="mt-5 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        @foreach ($related as $item)
                            <a href="{{ $item->url() }}" class="group flex flex-col bg-ink-900 border border-white/10 hover:border-brand-500 transition overflow-hidden">
                                <div class="keep-dark relative aspect-square overflow-hidden bg-white">
                                    @if ($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="" class="img-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                                    @endif
                                </div>
                                <div class="p-3 sm:p-4">
                                    <span class="font-semibold text-sm text-white group-hover:text-brand-300 transition line-clamp-2">{{ $item->name }}</span>
                                    @if ($item->price_label)
                                        <span class="mt-1 block font-display font-bold text-brand-400 text-sm">{{ $item->price_label }}</span>
                                    @endif
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    @include('partials.order-modal')
    </div>

    <x-cta title="Need help choosing the right material?">
        <x-cta-button href="{{ route('contact', ['product' => $product->name]) }}#quote">Ask an expert</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_intl') }}" icon="☎" outline>{{ config('site.phone') }}</x-cta-button>
    </x-cta>
</x-layouts.site>
