@php($services = \App\Models\Service::published()->ordered()->get())
<x-layouts.site
    title="Services | Industrial Installation — Dawistet"
    description="Boiler installation, industrial cladding, cyclones, incinerators, pizza ovens, fireplaces and roofing installed by Dawistet across Kenya."
    :keywords="[...$services->map(fn ($s) => $s->title.' Kenya'), 'insulation installation Kenya', 'refractory lining contractors', 'industrial installation services Nairobi']"
    image="images/industrial-cladding.webp"
    :schema="[\App\Support\Seo::services($services), \App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Services' => route('services')])]">

    <h1 class="sr-only">Installation Services</h1>

    <section class="pt-24 sm:pt-28 pb-14 sm:pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($services as $service)
                    <article id="{{ $service->slug }}" class="scroll-mt-28 group flex flex-col bg-ink-900 border border-white/10 hover:border-brand-500 transition overflow-hidden">
                        <div class="keep-dark relative aspect-[16/10] overflow-hidden bg-ink-800">
                            @if ($service->image_url)
                                <img src="{{ $service->image_url }}" alt="{{ $service->alt ?: $service->title }}" class="img-cover transition duration-500 group-hover:scale-105" loading="lazy" />
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5 sm:p-6">
                            <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white group-hover:text-brand-300 transition leading-tight">{{ $service->title }}</h2>
                            <p class="mt-3 text-sm text-steel-300 leading-relaxed flex-1">{{ $service->summary ?: Str::limit($service->text, 120) }}</p>
                            @if ($service->points)
                                <ul class="mt-4 space-y-1.5 text-sm text-steel-400">
                                    @foreach (array_slice($service->points, 0, 3) as $point)
                                        <li class="flex gap-2"><span class="text-brand-400 shrink-0">▸</span><span class="line-clamp-1">{{ $point }}</span></li>
                                    @endforeach
                                </ul>
                            @endif
                            <a href="{{ route('contact') }}#quote" class="mt-5 inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-brand-400 border-b-2 border-gold-400 pb-0.5 w-fit hover:text-brand-300 transition">
                                Enquire <span aria-hidden="true">→</span>
                            </a>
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
    </x-cta>
</x-layouts.site>
