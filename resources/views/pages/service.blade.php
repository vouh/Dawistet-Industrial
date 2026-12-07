<x-layouts.site
    :title="$service->title.' | Dawistet Industrial Installation — Kenya'"
    :description="Str::limit(($service->summary ?: $service->text).' By Dawistet Industrial (Dawistet Technology Industrial Limited) in Kenya.', 155)"
    :keywords="\App\Support\Seo::serviceKeywords($service)"
    :image="$service->image_url"
    :schema="[\App\Support\Seo::service($service), \App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Services' => route('services'), $service->title => $service->url()])]">

    <section class="pt-24 sm:pt-28 pb-16 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <nav class="font-mono text-xs uppercase tracking-widest text-steel-400" aria-label="Breadcrumb">
                <a href="{{ route('services') }}" class="hover:text-brand-300">Services</a>
                <span class="mx-2 text-gold-400" aria-hidden="true">/</span>
                <span class="text-steel-300" aria-current="page">{{ $service->title }}</span>
            </nav>

            <div class="mt-6 grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <div class="lg:col-span-7">
                    <div class="keep-dark relative aspect-[16/10] sm:aspect-[4/3] overflow-hidden bg-ink-900 border border-white/10">
                        @if ($service->image_url)
                            <img src="{{ $service->image_url }}" alt="{{ $service->alt ?: $service->title }}" class="absolute inset-0 img-cover" fetchpriority="high" decoding="async" />
                        @endif
                        <div class="absolute inset-x-0 top-0 h-1.5 brand-bar"></div>
                    </div>
                </div>

                <aside class="lg:col-span-5 lg:sticky lg:top-24 keep-dark bg-ink-900 border border-white/10 p-5 sm:p-7">
                    <p class="font-mono text-xs uppercase tracking-widest text-brand-400">Installation service</p>
                    <h1 class="mt-2 font-display font-extrabold uppercase text-[1.75rem] min-[380px]:text-3xl sm:text-4xl leading-[1.05] text-white">{{ $service->title }}</h1>
                    @if ($service->summary)
                        <p class="mt-4 text-steel-300 leading-relaxed">{{ $service->summary }}</p>
                    @endif

                    <div class="mt-6 grid grid-cols-2 gap-2">
                        <a href="{{ route('contact') }}#quote"
                           class="btn-primary inline-flex items-center justify-center gap-2 px-5 py-3.5 font-bold uppercase tracking-wider text-sm cut-corner-sm">
                            Enquire <span aria-hidden="true">→</span>
                        </a>
                        <a href="https://wa.me/{{ config('site.phone_intl') }}?text={{ rawurlencode("Hi Dawistet, I'm interested in {$service->title}.") }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-2 border border-[#25D366]/40 hover:border-[#25D366] text-white px-5 py-3.5 font-bold uppercase tracking-wider text-sm transition">
                            WhatsApp
                        </a>
                        <a href="tel:+{{ config('site.phone_team_intl') }}"
                           class="col-span-2 inline-flex items-center justify-center gap-2 border border-white/25 hover:border-brand-500 text-white px-5 py-3.5 font-bold uppercase tracking-wider text-sm transition">
                            Talk to our team · {{ config('site.phone_team') }}
                        </a>
                    </div>
                </aside>
            </div>

            <div class="mt-12 grid lg:grid-cols-12 gap-8 lg:gap-10">
                <div class="lg:col-span-7">
                    <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white">Service details</h2>
                    <div class="mt-4 text-steel-300 leading-relaxed space-y-4 text-base sm:text-lg whitespace-pre-line">{{ $service->text }}</div>
                </div>

                <div class="lg:col-span-5">
                    @if ($service->points)
                        <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white">What’s included</h2>
                        <ul class="mt-4 space-y-2">
                            @foreach ($service->points as $point)
                                <li class="flex gap-3 border border-white/10 bg-ink-900 px-4 py-3 text-sm text-steel-200">
                                    <span class="text-brand-400 shrink-0" aria-hidden="true">▸</span>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            @if ($others->isNotEmpty())
                <div class="mt-16 sm:mt-20">
                    <div class="flex items-end justify-between gap-4 mb-5">
                        <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white leading-none">More services</h2>
                        <a href="{{ route('services') }}" class="font-bold uppercase tracking-wider text-xs text-brand-400 hover:text-brand-300 transition">All services →</a>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-4">
                        @foreach ($others as $other)
                            <a href="{{ $other->url() }}" class="keep-dark group border border-white/10 hover:border-brand-500 bg-ink-900 overflow-hidden transition">
                                <div class="relative aspect-[16/10] bg-ink-950 overflow-hidden">
                                    @if ($other->image_url)
                                        <img src="{{ $other->image_url }}" alt="" class="absolute inset-0 img-cover transition duration-500 group-hover:scale-105" loading="lazy" decoding="async" />
                                    @endif
                                </div>
                                <div class="p-4">
                                    <p class="font-display font-extrabold uppercase text-base text-white group-hover:text-brand-300 transition">{{ $other->title }}</p>
                                    <p class="mt-1 text-xs font-bold uppercase tracking-wider text-brand-400">Learn more →</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <x-cta title="Ready for a site visit?">
        <x-cta-button href="{{ route('contact') }}#quote">Request a Quote</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_team_intl') }}" icon="☎" outline>Talk to our team</x-cta-button>
    </x-cta>
</x-layouts.site>
