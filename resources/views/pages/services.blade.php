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
                    {{-- Black photo card: image fades into black, title and tags sit on top; orange bar grows on hover. --}}
                    <article id="{{ $service->slug }}" class="keep-dark scroll-mt-28 group relative flex flex-col justify-end min-h-[400px] sm:min-h-[440px] overflow-hidden bg-black border border-white/10 hover:border-brand-500 transition">
                        @if ($service->image_url)
                            <img src="{{ $service->image_url }}" alt="{{ $service->alt ?: $service->title }}" class="absolute inset-0 img-cover opacity-70 transition duration-700 group-hover:scale-105 group-hover:opacity-50" loading="lazy" />
                        @endif
                        <div class="absolute inset-0 bg-linear-to-t from-black via-black/80 to-black/10"></div>
                        <div class="relative p-5 sm:p-7">
                            <span class="block h-1 w-10 bg-brand-500 transition-all duration-500 group-hover:w-24"></span>
                            <h2 class="mt-4 font-display font-extrabold uppercase text-2xl sm:text-3xl text-white leading-[1.05]">{{ $service->title }}</h2>
                            <p class="mt-3 text-sm text-steel-300 leading-relaxed line-clamp-3">{{ $service->summary ?: Str::limit($service->text, 120) }}</p>
                            @if ($service->points)
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach (array_slice($service->points, 0, 3) as $point)
                                        <span class="border border-white/25 bg-white/10 backdrop-blur px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-white">{{ $point }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <a href="{{ route('contact') }}#quote" class="mt-6 inline-flex items-center gap-3 btn-primary px-5 py-2.5 font-bold uppercase tracking-wider text-xs">
                                Enquire <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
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
