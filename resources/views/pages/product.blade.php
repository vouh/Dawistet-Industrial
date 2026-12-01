@php
    $uses = $product->usesList();
    $orderable = $product->only(['id', 'name', 'price_label']);
@endphp
<x-layouts.site
    :title="$product->name.' | '.$product->category->label().' — Dawistet'"
    :description="Str::limit($product->description, 155)"
    :keywords="\App\Support\Seo::productKeywords($product)"
    :image="$product->image_url"
    type="product"
    :schema="[\App\Support\Seo::product($product), \App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Products' => route('products'), $product->category->label() => route('products').'?category='.$product->category->value, $product->name => $product->url()])]">

    <div x-data="orderForm(@js(\App\Models\Product::orderFormReopen($errors)))" @keydown.escape.window="close()">
    <section class="pt-32 sm:pt-36 pb-20 sm:pb-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            {{-- Breadcrumb --}}
            <nav class="font-mono text-xs uppercase tracking-widest text-steel-400" aria-label="Breadcrumb">
                <a href="{{ route('products') }}" class="hover:text-brand-300">Products</a>
                <span class="mx-2 text-gold-400" aria-hidden="true">/</span>
                <a href="{{ route('products') }}#{{ $product->category->value }}" class="hover:text-brand-300">{{ $product->category->label() }}</a>
                <span class="mx-2 text-gold-400" aria-hidden="true">/</span>
                <span class="text-steel-300" aria-current="page">{{ $product->name }}</span>
            </nav>

            @include('partials.order-placed')

            <div class="mt-8 grid lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                {{-- Image --}}
                <div class="lg:col-span-7">
                    <div class="keep-dark zoom relative aspect-[4/3] overflow-hidden bg-ink-800 img-fallback cut-corner">
                        <span class="absolute inset-0 grid place-items-center font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-6xl text-white/10 text-center px-6 leading-none" aria-hidden="true">{{ $product->name }}</span>
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }} — {{ $product->category->label() }} in Kenya" class="relative img-cover" />
                        @endif
                        <span class="absolute top-4 left-4 bg-ink-950/80 backdrop-blur px-3 py-1 font-mono text-xs uppercase tracking-widest text-steel-200">{{ $product->category->badge() }}</span>
                        @if ($product->spec)
                            <span @class(['absolute top-4 right-4 px-3 py-1 font-mono text-xs uppercase tracking-widest', 'bg-gold-400 text-brand-950 font-semibold' => $product->is_hot, 'bg-white/10 text-white backdrop-blur' => ! $product->is_hot])>{{ $product->spec }}</span>
                        @endif
                    </div>
                </div>

                {{-- Summary + actions --}}
                <div class="lg:col-span-5 lg:sticky lg:top-32">
                    <h1 class="mt-4 font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-5xl leading-[1] text-white">{{ $product->name }}</h1>
                    @if ($product->price_label)
                        <p class="mt-5 font-display font-extrabold text-3xl text-white">{{ $product->price_label }}</p>
                    @endif
                    <p class="mt-6 text-lg text-steel-300 leading-relaxed">{{ $product->description }}</p>

                    <div class="mt-8 grid sm:grid-cols-2 gap-3">
                        <button type="button" @click="open(@js($orderable))"
                                class="btn-primary inline-flex items-center justify-center gap-3 px-6 py-4 font-bold uppercase tracking-wider text-sm cut-corner-sm">Order now <span aria-hidden="true">→</span></button>
                        <a href="{{ route('contact', ['product' => $product->name]) }}#quote"
                           class="inline-flex items-center justify-center gap-3 border border-white/25 hover:border-brand-500 text-white px-6 py-4 font-bold uppercase tracking-wider text-sm transition">Enquire</a>
                    </div>
                    <a href="https://wa.me/{{ config('site.phone_intl') }}?text={{ rawurlencode("Hi Dawistet, I'm interested in {$product->name}.") }}" target="_blank" rel="noopener"
                       class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-steel-300 hover:text-brand-300">
                        <span class="w-2 h-2 rounded-full bg-[#25D366]"></span> Ask about this on WhatsApp
                    </a>

                    <ul class="mt-8 pt-6 border-t border-white/10 space-y-2 text-sm text-steel-300">
                        <li class="flex gap-3"><span class="text-gold-400" aria-hidden="true">▸</span> Ratings confirmed against the manufacturer datasheet</li>
                        <li class="flex gap-3"><span class="text-gold-400" aria-hidden="true">▸</span> Supplied from stock, delivered across Kenya</li>
                        <li class="flex gap-3"><span class="text-gold-400" aria-hidden="true">▸</span> Installation by our crews available</li>
                    </ul>
                </div>
            </div>

            {{-- Details --}}
            <div class="mt-16 grid lg:grid-cols-12 gap-10">
                <div class="lg:col-span-7">
                    <h2 class="font-display font-extrabold uppercase text-2xl sm:text-3xl text-white">Typical applications</h2>
                    @if ($uses)
                        <ul class="mt-5 flex flex-wrap gap-2">
                            @foreach ($uses as $use)
                                <li class="border border-white/15 px-4 py-2 text-steel-200">{{ $use }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-4 text-steel-400">Ask our team about the right application for your site.</p>
                    @endif
                </div>
                <div class="lg:col-span-5">
                    <h2 class="font-display font-extrabold uppercase text-2xl sm:text-3xl text-white">Specification</h2>
                    <dl class="mt-5 border-t border-white/10 text-sm">
                        @foreach (array_filter([
                            'Category' => $product->category->label(),
                            'Rating / type' => $product->spec,
                            'High temperature' => $product->is_hot ? 'Yes' : null,
                            'Price' => $product->price_label,
                        ]) as $label => $value)
                            <div class="flex justify-between gap-6 py-3 border-b border-white/10">
                                <dt class="font-mono text-xs uppercase tracking-widest text-steel-400">{{ $label }}</dt>
                                <dd class="text-right font-semibold text-white">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>

            {{-- Related --}}
            @if ($related->isNotEmpty())
                <div class="mt-20">
                    <div class="flex items-end justify-between gap-4">
                        <h2 class="font-display font-extrabold uppercase text-2xl sm:text-3xl text-white">More {{ strtolower($product->category->label()) }}</h2>
                        <a href="{{ route('products') }}#{{ $product->category->value }}" class="text-sm font-bold uppercase tracking-wider text-brand-400 hover:text-brand-300 border-b-2 border-gold-400 pb-0.5">View all →</a>
                    </div>
                    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($related as $item)
                            <a href="{{ $item->url() }}" class="group flex flex-col bg-ink-900 border border-white/10 hover:border-brand-500 transition">
                                <div class="keep-dark zoom relative aspect-[16/10] overflow-hidden bg-ink-800 img-fallback">
                                    @if ($item->image_url)
                                        <img src="{{ $item->image_url }}" alt="" class="img-cover" loading="lazy" />
                                    @endif
                                </div>
                                <div class="p-5 flex items-center justify-between gap-4">
                                    <span class="font-display font-extrabold uppercase text-xl text-white group-hover:text-brand-300 transition">{{ $item->name }}</span>
                                    <span class="text-brand-400" aria-hidden="true">→</span>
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
