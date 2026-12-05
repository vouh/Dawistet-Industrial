{{-- Centred order form. Must sit inside an element with x-data="orderForm(...)". --}}
{{-- No enter transition: Order must feel instant on the heavy products grid. --}}
<div x-show="$store.order.product" x-cloak class="fixed inset-0 z-[60] bg-[rgba(7,9,12,.7)]" @click="close()"></div>
<div x-show="$store.order.product" x-cloak class="fixed inset-0 z-[61] grid place-items-center p-4 pointer-events-none">
    <form id="order-modal" method="POST" action="{{ route('orders.store') }}" role="dialog" aria-modal="true" aria-labelledby="order-title"
          class="pointer-events-auto w-full max-w-xl max-h-[92vh] overflow-y-auto bg-ink-950 border border-white/10 shadow-2xl"
          @click.stop>
        @csrf
        <div class="brand-bar h-1.5"></div>
        <div class="p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-mono text-xs uppercase tracking-mega text-brand-400">Place an order</p>
                    <h2 id="order-title" class="mt-2 font-display font-extrabold uppercase text-2xl sm:text-3xl leading-tight text-white" x-text="$store.order.product?.name"></h2>
                    <p class="mt-1 text-steel-400" x-show="$store.order.product?.price_label" x-text="$store.order.product?.price_label"></p>
                </div>
                <button type="button" @click="close()" class="w-10 h-10 shrink-0 grid place-items-center border border-white/15 text-white hover:border-brand-500" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            @if ($errors->order->any())
                <p class="mt-5 border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-400" role="alert">Please check the highlighted fields.</p>
            @endif

            <input type="hidden" name="product_id" :value="$store.order.product?.id" />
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
                               @if ($type === 'number') min="0.01" max="100000" step="0.01" inputmode="decimal" @else maxlength="{{ \App\Support\InputRules::MAX[$field === 'customer_name' ? 'name' : $field] }}" @endif
                               @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif @if ($type === 'tel') @include('partials.phone-attrs') @endif placeholder="{{ $placeholder }}" @required($required)
                               @if ($loop->first) x-ref="first" @endif @error($field, 'order') aria-invalid="true" @enderror />
                        @error($field, 'order') <span class="mt-1 block text-sm text-red-400">{{ $message }}</span> @enderror
                    </label>
                @endforeach
                <label class="block sm:col-span-2">
                    <span class="font-mono text-xs uppercase tracking-widest text-steel-300">Notes</span>
                    <textarea class="field mt-2 min-h-[90px]" name="notes" maxlength="{{ \App\Support\InputRules::MAX['notes'] }}" placeholder="Size, thickness, temperature rating, when you need it…">{{ old('notes') }}</textarea>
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
