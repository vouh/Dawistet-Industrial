{{-- Location map — sits above the site footer --}}
<section class="keep-dark border-t border-white/10 bg-ink-950" aria-labelledby="map-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-10 sm:pt-12 pb-5">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-400">Find us</p>
                <h2 id="map-heading" class="mt-1 font-display font-extrabold uppercase text-xl sm:text-2xl text-white leading-none">
                    {{ config('site.location') }}
                </h2>
            </div>
            <a href="{{ config('site.maps_url') }}" target="_blank" rel="noopener"
               class="font-bold uppercase tracking-wider text-xs text-brand-400 hover:text-brand-300 transition shrink-0">
                Open in Google Maps →
            </a>
        </div>
    </div>
    <div class="relative overflow-hidden border-t border-white/10 bg-ink-900 h-96 sm:h-[30rem]">
        <iframe
            title="Dawistet Industrial location on Google Maps"
            src="{{ config('site.maps_embed_url') }}"
            class="absolute inset-0 w-full h-full border-0 grayscale-[20%] contrast-[1.05]"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen></iframe>
    </div>
</section>
