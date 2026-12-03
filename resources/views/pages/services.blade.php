@php($services = \App\Models\Service::published()->ordered()->get())
<x-layouts.site
    title="Services | Industrial Installation — Dawistet"
    description="Boiler installation, industrial cladding, cyclones, incinerators, pizza ovens, fireplaces and roofing installed by Dawistet across Kenya."
    :keywords="[...$services->map(fn ($s) => $s->title.' Kenya'), 'insulation installation Kenya', 'refractory lining contractors', 'industrial installation services Nairobi']"
    image="images/industrial-cladding.webp"
    :schema="[\App\Support\Seo::services($services), \App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Services' => route('services')])]">

    <x-page-hero image="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=2000&q=80" size="text-[1.875rem] sm:text-[7vw] lg:text-[5.5rem]">
        We supply it.<br /><span class="text-brand-400">We install it.</span>
    </x-page-hero>

    <section class="py-24 sm:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-28">
            @foreach ($services as $service)
                {{-- Alternate the image left / right on large screens. --}}
                @php($flip = $loop->even)
                <article id="{{ $service->slug }}" class="scroll-mt-32 grid lg:grid-cols-12 gap-10 items-center">
                    <div @class(['reveal zoom lg:col-span-7 relative aspect-[16/10] overflow-hidden cut-corner bg-ink-800', 'lg:order-2' => $flip])>
                        @if ($service->image_url)
                            <img src="{{ $service->image_url }}" alt="{{ $service->alt ?: $service->title }}" class="img-cover" loading="lazy" />
                        @endif
                    </div>
                    <div @class(['lg:col-span-5', 'lg:order-1' => $flip])>
                        <p class="reveal font-display font-extrabold text-6xl sm:text-8xl text-outline-gold leading-none">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <h2 class="reveal mt-4 font-display font-extrabold uppercase text-2xl sm:text-4xl lg:text-5xl text-white break-words" data-delay="1">{{ $service->title }}</h2>
                        <p class="reveal mt-5 text-lg text-steel-300" data-delay="2">{{ $service->text }}</p>
                        @if ($service->points)
                            <ul class="reveal mt-6 space-y-2 text-steel-300" data-delay="3">
                                @foreach ($service->points as $point)
                                    <li class="flex gap-3"><span class="text-brand-400">▸</span>{{ $point }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <x-cta title="Need it installed? Book a site visit.">
        <x-cta-button href="{{ route('contact') }}#quote">Request a Quote</x-cta-button>
    </x-cta>
</x-layouts.site>
