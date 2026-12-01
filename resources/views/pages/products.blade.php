<x-layouts.site
    title="Products | Industrial Insulation & Refractory Materials — Dawistet"
    description="Rockwool, ceramic fibre, fire bricks, Maxheat castables, acoustic foam, Armaflex and more — industrial insulation and refractory materials in Kenya."
    :keywords="[...collect($categories)->map(fn ($c) => $c->label().' Kenya'), ...$products->take(15)->map(fn ($p) => $p->name.' Kenya'), 'insulation materials price list Kenya']"
    :schema="[\App\Support\Seo::productList($products), \App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Products' => route('products')])]">

    <div x-data="orderForm(@js(\App\Models\Product::orderFormReopen($errors)))" @keydown.escape.window="close()">
    <section class="pt-36 sm:pt-40 pb-20 sm:pb-28"
             x-data="productFilter(@js(array_column($categories, 'value')))">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <h1 class="sr-only">Products</h1>
            <div>
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter products">
                    @foreach (['all' => 'All'] + collect($categories)->mapWithKeys(fn ($c) => [$c->value => $c->shortLabel()])->all() as $value => $label)
                        <button type="button" role="tab" @click="select('{{ $value }}')" :aria-selected="active === '{{ $value }}'"
                                class="tab-btn border border-white/15 text-white px-5 py-3 font-bold uppercase tracking-wider text-sm transition">{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            @include('partials.order-placed')

            <div class="mt-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($products as $product)
                    <article x-show="shows('{{ $product->category->value }}')" class="group relative flex flex-col bg-ink-900 border border-white/10 hover:border-brand-500 transition">
                        <a href="{{ $product->url() }}" class="keep-dark zoom relative block aspect-[4/3] overflow-hidden bg-ink-800 img-fallback" tabindex="-1" aria-hidden="true">
                            <span class="absolute inset-0 grid place-items-center font-display font-extrabold uppercase text-3xl sm:text-5xl text-white/10 text-center px-4 leading-none" aria-hidden="true">{{ $product->name }}</span>
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }} — {{ $product->category->label() }} in Kenya" class="relative img-cover" loading="lazy" />
                            @endif
                            <span class="absolute top-4 left-4 bg-ink-950/80 backdrop-blur px-3 py-1 font-mono text-xs uppercase tracking-widest text-steel-200">{{ $product->category->badge() }}</span>
                            @if ($product->spec)
                                <span @class(['absolute top-4 right-4 px-3 py-1 font-mono text-xs uppercase tracking-widest', 'bg-gold-400 text-brand-950 font-semibold' => $product->is_hot, 'bg-white/10 text-white backdrop-blur' => ! $product->is_hot])>{{ $product->spec }}</span>
                            @endif
                        </a>
                        <div class="flex-1 flex flex-col p-5 sm:p-7">
                            <span class="font-mono text-xs text-brand-400">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-1 font-display font-extrabold uppercase text-2xl sm:text-3xl text-white break-words"><a href="{{ $product->url() }}" class="hover:text-brand-300 transition">{{ $product->name }}</a></h3>
                            <p class="mt-3 text-steel-300 leading-relaxed">{{ $product->description }}</p>
                            @if ($product->uses)
                                <p class="mt-5 pt-5 border-t border-white/10 text-sm text-steel-400"><span class="font-mono text-xs uppercase tracking-widest text-steel-200 block mb-1">Typical applications</span>{{ $product->uses }}</p>
                            @endif
                            <div class="mt-auto pt-6">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-display font-bold text-xl text-white">{{ $product->price_label }}</span>
                                    <a href="{{ $product->url() }}" class="shrink-0 text-sm font-bold uppercase tracking-wider text-brand-400 hover:text-brand-300 border-b-2 border-gold-400 pb-0.5 transition">Learn more <span aria-hidden="true">→</span></a>
                                </div>
                                <div class="mt-4 grid grid-cols-2 gap-2">
                                    <button type="button" @click="open(@js($product->only(['id', 'name', 'price_label'])))"
                                            class="btn-primary inline-flex items-center justify-center gap-2 px-3 sm:px-4 py-3 font-bold uppercase tracking-wider text-sm">Order <span aria-hidden="true">→</span></button>
                                    <a href="{{ route('contact', ['product' => $product->name]) }}#quote" class="inline-flex items-center justify-center gap-2 border border-white/15 hover:border-brand-500 text-white px-3 sm:px-4 py-3 font-bold uppercase tracking-wider text-sm transition">Enquire</a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="sm:col-span-2 lg:col-span-3 border border-dashed border-white/15 p-16 text-center font-mono uppercase tracking-widest text-steel-400">No products published yet.</p>
                @endforelse
            </div>

            <p class="mt-10 font-mono text-xs uppercase tracking-widest text-steel-400">Thickness, density and temperature ratings confirmed per order against the manufacturer datasheet.</p>
        </div>
    </section>

    @include('partials.order-modal')
    </div>

    <x-cta title="Not sure which material you need?">
        <x-cta-button href="{{ route('contact') }}#quote">Ask an expert</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_intl') }}" icon="☎" outline>{{ config('site.phone') }}</x-cta-button>
    </x-cta>
</x-layouts.site>
