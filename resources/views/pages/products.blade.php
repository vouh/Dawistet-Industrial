<x-layouts.site
    title="Products | Dawistet Industrial — Insulation & Refractory Materials Kenya"
    description="Shop Dawistet Industrial products in Kenya: rockwool, ceramic fibre, fire bricks, Maxheat castables, acoustic foam, Armaflex and more. Enquire for pricing or order online."
    :keywords="['Dawistet products', 'Dawistet Industrial catalogue', ...$categories->map(fn ($c) => $c->name.' Kenya'), ...$products->take(20)->map(fn ($p) => $p->name.' Kenya'), 'buy insulation Kenya', 'insulation materials price list Kenya']"
    :schema="[\App\Support\Seo::productList($products), \App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Products' => route('products')])]">

    <style>
        html.light .shop-card { background: #fff; border-color: rgba(60,45,35,.12); }
        html.light .shop-card .shop-title { color: #1f1a17; }
        html.light .shop-card .shop-meta { color: #5f5a55; }
    </style>

    <div x-data="orderForm(@js(\App\Models\Product::orderFormReopen($errors)))" @keydown.escape.window="close()">
        <section class="pt-24 sm:pt-28 pb-16 sm:pb-24"
                 x-data="productFilter(@js($categories->pluck('slug')), @js($categories->pluck('name', 'slug')))"
                 @keydown.escape.window="open = false">
            <div class="max-w-7xl mx-auto px-4 sm:px-6">
                <h1 class="sr-only">Dawistet Industrial products — insulation and refractory materials in Kenya</h1>
                <div class="flex justify-end">
                    <a href="{{ route('contact') }}#quote" class="inline-flex items-center gap-2 font-bold uppercase tracking-wider text-sm text-brand-400 border-b-2 border-gold-400 pb-0.5 hover:text-brand-300 transition">
                        Request a quote →
                    </a>
                </div>

                <div class="mt-8">
                    @include('partials.product-filter')
                </div>

                @include('partials.order-placed')

                <div class="mt-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                    @forelse ($products as $product)
                        @include('partials.product-card', [
                            'product' => $product,
                            'filterable' => true,
                            'cardClass' => 'shop-card',
                        ])
                    @empty
                        <p class="col-span-full border border-dashed border-white/15 p-12 text-center font-mono uppercase tracking-widest text-steel-400">No products published yet.</p>
                    @endforelse
                </div>

                <p class="mt-8 font-mono text-xs uppercase tracking-widest text-steel-400">Thickness, density and temperature ratings confirmed per order against the manufacturer datasheet.</p>
            </div>
        </section>

        @include('partials.order-modal')
    </div>

    <x-cta title="Not sure which material you need?">
        <x-cta-button href="{{ route('contact') }}#quote">Ask an expert</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_intl') }}" icon="☎" outline>{{ config('site.phone') }}</x-cta-button>
    </x-cta>
</x-layouts.site>
