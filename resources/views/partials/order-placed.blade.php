{{-- "Order received" confirmation, shown after a website order (see OrderRequestController). --}}
@if ($placed = session('order_placed'))
    <div id="order-placed" class="mt-10 scroll-mt-32 relative border border-white/10 bg-ink-900 p-6 sm:p-8" role="status">
        <div class="brand-bar h-1.5 -mt-6 sm:-mt-8 -mx-6 sm:-mx-8 mb-6"></div>
        <p class="font-mono text-xs uppercase tracking-mega text-brand-400">Order received</p>
        <p class="mt-2 font-display font-extrabold uppercase text-2xl sm:text-3xl text-white">Thank you — your order {{ $placed['reference'] }} is in.</p>
        <p class="mt-2 text-steel-300">We've received your order for <strong class="text-white">{{ $placed['product'] }}</strong>. Our team will call you to confirm the price, delivery and payment.</p>
        <a href="{{ $placed['whatsapp'] }}" target="_blank" rel="noopener" class="mt-5 inline-flex items-center gap-3 bg-[#25D366] text-[#062a16] font-bold uppercase tracking-wider px-6 py-3 text-sm hover:brightness-110 transition">Also send on WhatsApp <span aria-hidden="true">→</span></a>
    </div>
@endif
