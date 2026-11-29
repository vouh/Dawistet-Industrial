<x-layouts.site
    title="Projects | Dawistet Industrial"
    description="Recent Dawistet installation projects — pizza ovens, industrial cladding, cyclones, roof ventilation and refractory linings in Kenya.">

    <x-page-hero image="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=2000&q=80" height="min-h-[70svh]" glow>
        Proof in<br /><span class="text-brand-400">the field.</span>
    </x-page-hero>

    <section class="py-24 sm:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <p class="reveal max-w-2xl text-lg text-steel-300">A selection of installations completed by our crews — from refractory-built pizza ovens to cladding and roof ventilation on working plant.</p>

            <div class="mt-14 grid md:grid-cols-6 gap-4 auto-rows-[280px]">
                @foreach (config('site.projects') as $project)
                    @php($large = $loop->first)
                    <figure class="keep-dark reveal zoom group relative overflow-hidden bg-ink-800 img-fallback {{ $project['span'] }}" @if ($loop->index % 3) data-delay="{{ $loop->index % 3 }}" @endif>
                        <span @class(['absolute inset-0 grid place-items-center font-display font-extrabold uppercase text-white/10', $large ? 'text-6xl' : 'text-5xl']) aria-hidden="true">{{ $project['ghost'] }}</span>
                        <img src="{{ str_starts_with($project['image'], 'http') ? $project['image'] : asset($project['image']) }}" alt="{{ $project['alt'] }}" class="relative img-cover" loading="lazy" />
                        <div class="absolute inset-0 bg-linear-to-t from-ink-950 via-transparent to-transparent"></div>
                        <figcaption @class(['absolute bottom-0 inset-x-0', $large ? 'p-7' : 'p-6'])>
                            <span class="font-mono text-[11px] uppercase tracking-widest text-brand-300">{{ $project['tag'] }}</span>
                            <h2 @class(['font-display font-extrabold uppercase text-white mt-1', $large ? 'text-4xl' : 'text-3xl'])>{{ $project['title'] }}</h2>
                            @isset($project['text'])
                                <p class="text-steel-300 mt-1">{{ $project['text'] }}</p>
                            @endisset
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta title="Your project could be next.">
        <x-cta-button href="{{ route('contact') }}#quote">Start a project</x-cta-button>
    </x-cta>
</x-layouts.site>
