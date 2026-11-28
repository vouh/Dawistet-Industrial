<footer class="keep-dark relative bg-ink-950 border-t border-white/10 overflow-hidden">
    <div class="brand-bar h-2"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-20 pb-10">
        <div class="grid lg:grid-cols-12 gap-12">
            <div class="lg:col-span-5">
                <x-logo />
                <p class="mt-6 text-steel-400 max-w-sm leading-relaxed">Thermal, refractory, acoustic and specialist insulation materials — supplied and installed by one accountable team, from enquiry to completion.</p>
                <a href="https://wa.me/{{ config('site.phone_intl') }}" target="_blank" rel="noopener" class="mt-8 inline-flex items-center gap-3 border border-brand-400 text-brand-300 hover:bg-brand-600 hover:text-white transition px-5 py-3 font-bold uppercase tracking-wider text-sm">
                    Chat on WhatsApp <span aria-hidden="true">→</span>
                </a>
            </div>
            <div class="lg:col-span-2">
                <h3 class="font-mono text-xs uppercase tracking-mega text-brand-400 mb-5">Services</h3>
                <ul class="space-y-3 text-steel-300">
                    @foreach (['cyclones' => 'Cyclone Installation', 'cladding' => 'Industrial Cladding', 'ovens' => 'Ovens & Fireplaces', 'boilers' => 'Boilers', 'incinerators' => 'Incinerators', 'roofing' => 'Roofing'] as $id => $label)
                        <li><a class="hover:text-white" href="{{ route('services') }}#{{ $id }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-2">
                <h3 class="font-mono text-xs uppercase tracking-mega text-brand-400 mb-5">Products</h3>
                <ul class="space-y-3 text-steel-300">
                    @foreach (\App\Enums\ProductCategory::cases() as $category)
                        <li><a class="hover:text-white" href="{{ route('products') }}#{{ $category->value }}">{{ $category->label() }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-3">
                <h3 class="font-mono text-xs uppercase tracking-mega text-brand-400 mb-5">Contact</h3>
                <ul class="space-y-3 text-steel-300 break-words">
                    <li><a class="hover:text-white text-2xl font-display font-bold text-white" href="tel:+{{ config('site.phone_intl') }}">{{ config('site.phone') }}</a></li>
                    <li><a class="hover:text-white" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                    <li>{{ config('site.location') }}</li>
                </ul>
            </div>
        </div>
        <div class="mt-20 font-display font-extrabold uppercase leading-none text-[13vw] lg:text-[9.5rem] text-outline select-none" aria-hidden="true">Dawistet</div>
        <div class="mt-6 pt-6 border-t border-white/10 flex flex-col sm:flex-row gap-3 justify-between font-mono text-xs uppercase tracking-widest text-steel-400">
            <span>© {{ date('Y') }} {{ config('site.company') }}</span>
            <span>Quality solutions · Built to take the heat</span>
        </div>
    </div>
</footer>
