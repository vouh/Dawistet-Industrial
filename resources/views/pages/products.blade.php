<x-layouts.site
    title="Products | Industrial Insulation & Refractory Materials — Dawistet"
    description="Rockwool, ceramic fibre, fire bricks, Maxheat castables, acoustic foam, Armaflex and more — industrial insulation and refractory materials in Kenya.">

    @php
        // After a failed order, reopen the form with the visitor's input and errors.
        $reopen = $errors->order->any() ? \App\Models\Product::find(old('product_id'))?->only(['id', 'name', 'price_label']) : null;
    @endphp
    <div x-data="orderForm(@js($reopen))" @keydown.escape.window="close()">
    <section class="pt-36 sm:pt-40 pb-20 sm:pb-28"
             x-data="productFilter(@js(array_column($categories, 'value')))">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">
                <div>
                    <p class="font-mono text-xs uppercase tracking-mega text-brand-400">// Browse by category</p>
                    <h1 class="mt-4 font-display font-extrabold uppercase text-4xl sm:text-5xl leading-[1] text-white">Our product range</h1>
                </div>
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter products">
                    @foreach (['all' => 'All'] + collect($categories)->mapWithKeys(fn ($c) => [$c->value => $c->shortLabel()])->all() as $value => $label)
                        <button type="button" role="tab" @click="select('{{ $value }}')" :aria-selected="active === '{{ $value }}'"
                                class="tab-btn border border-white/15 text-white px-5 py-3 font-bold uppercase tracking-wider text-sm transition">{{ $label }}</button>
                    @endforeach
                </div>
            </div>

            @if ($placed = session('order_placed'))
                <div id="order-placed" class="mt-10 scroll-mt-32 relative border border-white/10 bg-ink-900 p-6 sm:p-8" role="status">
                    <div class="brand-bar h-1.5 -mt-6 sm:-mt-8 -mx-6 sm:-mx-8 mb-6"></div>
                    <p class="font-mono text-xs uppercase tracking-mega text-brand-400">Order received</p>
                    <p class="mt-2 font-display font-extrabold uppercase text-2xl sm:text-3xl text-white">Thank you — your order {{ $placed['reference'] }} is in.</p>
                    <p class="mt-2 text-steel-300">We've received your order for <strong class="text-white">{{ $placed['product'] }}</strong>. Our team will call you to confirm the price, delivery and payment.</p>
                    <a href="{{ $placed['whatsapp'] }}" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-3 bg-[#25D366] text-[#062a16] font-bold uppercase tracking-wider px-6 py-3 text-sm hover:brightness-110 transition">Also send on WhatsApp <span aria-hidden="true">→</span></a>
                </div>
            @endif

            <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($products as $product)
                    <article x-show="shows('{{ $product->category->value }}')" class="group relative flex flex-col bg-ink-900 border border-white/10 hover:border-brand-500 transition">
                        <div class="keep-dark zoom relative aspect-[4/3] overflow-hidden bg-ink-800 img-fallback">
                            <span class="absolute inset-0 grid place-items-center font-display font-extrabold uppercase text-3xl sm:text-5xl text-white/10 text-center px-4 leading-none" aria-hidden="true">{{ $product->name }}</span>
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="relative img-cover" loading="lazy" />
                            @endif
                            <span class="absolute top-4 left-4 bg-ink-950/80 backdrop-blur px-3 py-1 font-mono text-[11px] uppercase tracking-widest text-steel-200">{{ $product->category->badge() }}</span>
                            @if ($product->spec)
                                <span @class(['absolute top-4 right-4 px-3 py-1 font-mono text-[11px] uppercase tracking-widest', 'bg-gold-400 text-brand-950 font-semibold' => $product->is_hot, 'bg-white/10 text-white backdrop-blur' => ! $product->is_hot])>{{ $product->spec }}</span>
                            @endif
                        </div>
                        <div class="flex-1 flex flex-col p-7">
                            <span class="font-mono text-xs text-brand-400">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-1 font-display font-extrabold uppercase text-3xl text-white">{{ $product->name }}</h3>
                            <p class="mt-3 text-steel-300 leading-relaxed">{{ $product->description }}</p>
                            @if ($product->uses)
                                <p class="mt-5 pt-5 border-t border-white/10 text-sm text-steel-400"><span class="font-mono text-[11px] uppercase tracking-widest text-steel-200 block mb-1">Typical applications</span>{{ $product->uses }}</p>
                            @endif
                            <div class="mt-auto pt-6">
                                <span @class(['font-display font-bold text-xl', $product->price ? 'text-white' : 'text-steel-400'])>{{ $product->price_label ?? 'Price on request' }}</span>
                                <div class="mt-4 grid grid-cols-2 gap-2">
                                    <button type="button" @click="open(@js($product->only(['id', 'name', 'price_label'])))"
                                            class="btn-primary inline-flex items-center justify-center gap-2 px-4 py-3 font-bold uppercase tracking-wider text-sm">Order <span aria-hidden="true">→</span></button>
                                    <a href="{{ route('contact', ['product' => $product->name]) }}#quote" class="inline-flex items-center justify-center gap-2 border border-white/15 hover:border-brand-500 text-white px-4 py-3 font-bold uppercase tracking-wider text-sm transition">Enquire</a>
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

    {{-- ORDER FORM (centred card) --}}
    <div x-show="product" x-cloak x-transition.opacity class="fixed inset-0 z-[60] bg-[rgba(4,11,36,.7)] backdrop-blur-sm" @click="close()"></div>
    <div x-show="product" x-cloak x-transition class="fixed inset-0 z-[61] grid place-items-center p-4 pointer-events-none">
        <form method="POST" action="{{ route('orders.store') }}" role="dialog" aria-modal="true" aria-labelledby="order-title"
              class="pointer-events-auto w-full max-w-xl max-h-[92vh] overflow-y-auto bg-ink-950 border border-white/10 shadow-2xl">
            @csrf
            <div class="brand-bar h-1.5"></div>
            <div class="p-6 sm:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-mega text-brand-400">Place an order</p>
                        <h2 id="order-title" class="mt-2 font-display font-extrabold uppercase text-2xl sm:text-3xl leading-tight text-white" x-text="product?.name"></h2>
                        <p class="mt-1 text-steel-400" x-text="product?.price_label ?? 'Price on request — we will confirm it with you'"></p>
                    </div>
                    <button type="button" @click="close()" class="w-10 h-10 shrink-0 grid place-items-center border border-white/15 text-white hover:border-brand-500" aria-label="Close">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>

                @if ($errors->order->any())
                    <p class="mt-5 border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-400" role="alert">Please check the highlighted fields.</p>
                @endif

                <input type="hidden" name="product_id" :value="product?.id" />
                <div class="hidden" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off" /></div>

                <div class="mt-6 grid sm:grid-cols-2 gap-4">
                    @foreach ([
                        ['quantity', 'Quantity *', 'number', '', '1', true, 'sm:col-span-2'],
                        ['customer_name', 'Your name *', 'text', 'name', 'Full name', true, ''],
                        ['phone', 'Phone *', 'tel', 'tel', '07xx xxx xxx', true, ''],
                        ['email', 'Email', 'email', 'email', 'you@company.com', false, ''],
                        ['company', 'Company', 'text', 'organization', 'Company name', false, ''],
                        ['delivery', 'Delivery location', 'text', 'street-address', 'Town / site address', false, 'sm:col-span-2'],
                    ] as [$field, $label, $type, $autocomplete, $placeholder, $required, $span])
                        <label @class(['block', $span])>
                            <span class="font-mono text-xs uppercase tracking-widest text-steel-300">{{ $label }}</span>
                            <input class="field mt-2" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $field === 'quantity' ? 1 : null) }}"
                                   @if ($type === 'number') min="0.01" step="any" @endif
                                   @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif placeholder="{{ $placeholder }}" @required($required)
                                   @if ($loop->first) x-ref="first" @endif @error($field, 'order') aria-invalid="true" @enderror />
                            @error($field, 'order') <span class="mt-1 block text-sm text-red-400">{{ $message }}</span> @enderror
                        </label>
                    @endforeach
                    <label class="block sm:col-span-2">
                        <span class="font-mono text-xs uppercase tracking-widest text-steel-300">Notes</span>
                        <textarea class="field mt-2 min-h-[90px]" name="notes" placeholder="Size, thickness, temperature rating, when you need it…">{{ old('notes') }}</textarea>
                    </label>
                </div>

                <div class="mt-6 flex flex-col-reverse sm:flex-row gap-3 sm:justify-end">
                    <button type="button" @click="close()" class="border border-white/15 hover:border-brand-500 text-white px-6 py-4 font-bold uppercase tracking-wider text-sm transition">Cancel</button>
                    <button type="submit" class="btn-primary inline-flex items-center justify-center gap-3 px-8 py-4 font-bold uppercase tracking-wider text-sm">Send order <span aria-hidden="true">→</span></button>
                </div>
                <p class="mt-4 text-xs text-steel-400">No payment now — we'll call to confirm price, delivery and payment.</p>
            </div>
        </form>
    </div>
    </div>

    <x-cta title="Not sure which material you need?">
        <x-cta-button href="{{ route('contact') }}#quote">Ask an expert</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_intl') }}" icon="☎" outline>{{ config('site.phone') }}</x-cta-button>
    </x-cta>
</x-layouts.site>
