<x-layouts.site
    title="Services | Dawistet Industrial Installation — Kenya"
    description="Dawistet Industrial installation services across Kenya: boiler installation, industrial cladding, cyclones, incinerators, pizza ovens, fireplaces and roofing."
    :keywords="['Dawistet services', 'Dawistet Industrial installation', ...$services->map(fn ($s) => $s->title.' Kenya'), 'insulation installation Kenya', 'refractory lining contractors', 'industrial installation services Nairobi']"
    image="images/industrial-cladding.webp"
    :schema="[\App\Support\Seo::services($services), \App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Services' => route('services')])]">

    <h1 class="sr-only">Installation Services</h1>

    <section class="pt-24 sm:pt-28 pb-14 sm:pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
                @forelse ($services as $service)
                    <article id="{{ $service->slug }}" class="keep-dark scroll-mt-28 group flex flex-col bg-ink-900 border border-white/10 hover:border-brand-500 transition overflow-hidden">
                        <a href="{{ $service->url() }}" class="relative block aspect-[16/10] overflow-hidden bg-ink-950">
                            @if ($service->image_url)
                                <img src="{{ $service->image_url }}"
                                     alt="{{ $service->alt ?: $service->title }}"
                                     class="absolute inset-0 img-cover transition duration-700 group-hover:scale-[1.04]"
                                     loading="lazy" decoding="async" />
                            @else
                                <span class="absolute inset-0 grid place-items-center font-display font-extrabold uppercase text-2xl text-white/10 px-6 text-center">{{ $service->title }}</span>
                            @endif
                            <span class="absolute inset-x-0 top-0 h-1 brand-bar opacity-90"></span>
                        </a>

                        <div class="flex flex-1 flex-col p-5 sm:p-6">
                            <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white leading-tight">
                                <a href="{{ $service->url() }}" class="hover:text-brand-300 transition">{{ $service->title }}</a>
                            </h2>
                            <p class="mt-3 text-sm text-steel-300 leading-relaxed line-clamp-3">
                                {{ $service->summary ?: Str::limit(strip_tags($service->text), 140) }}
                            </p>

                            <div class="mt-auto pt-6 flex flex-wrap gap-2">
                                <a href="{{ $service->url() }}"
                                   class="inline-flex items-center gap-2 border border-white/20 hover:border-brand-500 text-white px-4 py-2.5 font-bold uppercase tracking-wider text-xs transition">
                                    Learn more <span aria-hidden="true">→</span>
                                </a>
                                <a href="{{ route('contact') }}#quote"
                                   class="inline-flex items-center gap-2 btn-primary px-4 py-2.5 font-bold uppercase tracking-wider text-xs">
                                    Enquire
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="sm:col-span-2 lg:col-span-3 border border-dashed border-white/15 p-12 text-center font-mono uppercase tracking-widest text-steel-400">No services published yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <x-cta title="Need it installed? Book a site visit.">
        <x-cta-button href="{{ route('contact') }}#quote">Request a Quote</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_team_intl') }}" icon="☎" outline>Talk to our team</x-cta-button>
    </x-cta>
</x-layouts.site>
