<x-layouts.site
    title="Projects | Dawistet Industrial Installation Portfolio — Kenya"
    description="Recent Dawistet Industrial projects in Kenya — pizza ovens, industrial cladding, cyclones, roof ventilation and refractory linings."
    :keywords="['Dawistet projects', 'Dawistet Industrial portfolio', ...$projects->map(fn ($p) => $p->title.' Kenya')->unique(), 'insulation projects Kenya', 'refractory installation portfolio']"
    :image="$projects->first()?->image_url"
    :schema="[\App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Projects' => route('projects')])]">

    <h1 class="sr-only">Dawistet Industrial projects — installation portfolio in Kenya</h1>

    <section class="pt-24 sm:pt-28 pb-14 sm:pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <p class="max-w-2xl text-steel-300">A selection of installations completed by our crews — from refractory-built pizza ovens to cladding and roof ventilation on working plant.</p>

            {{-- Portfolio cards (different from Services): photo strip + dossier panel with index number. Wide/Feature span two columns. --}}
            <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 lg:grid-flow-dense gap-5 sm:gap-6">
                @forelse ($projects as $project)
                    @php($wide = in_array($project->sizeAt($loop->index), ['large', 'wide'], true))
                    @php($number = str_pad($loop->iteration, 2, '0', STR_PAD_LEFT))
                    @php($wa = 'https://wa.me/'.config('site.phone_intl').'?text='.rawurlencode("Hi Dawistet, I'd like to enquire about {$project->title}."))
                    <article @class([
                        'project-card keep-dark reveal group relative flex flex-col overflow-hidden bg-ink-950 border border-white/10 hover:border-brand-500 transition',
                        'sm:col-span-2 lg:flex-row' => $wide,
                    ]) @if ($loop->index % 3) data-delay="{{ $loop->index % 3 }}" @endif>
                        <a href="{{ $project->url() }}" tabindex="-1" aria-hidden="true" @class([
                            'relative block overflow-hidden bg-ink-800 img-fallback shrink-0',
                            $wide ? 'aspect-[16/10] sm:aspect-[21/9] lg:aspect-auto lg:w-[55%] lg:min-h-[300px]' : 'aspect-[4/3]',
                        ])>
                            @if ($project->image_url)
                                <img src="{{ $project->image_url }}" alt="{{ $project->alt ?: $project->title }}" class="absolute inset-0 img-cover transition duration-700 group-hover:scale-[1.04]" loading="lazy" decoding="async" />
                            @else
                                <span class="absolute inset-0 grid place-items-center font-display font-extrabold uppercase text-2xl text-white/10 px-6 text-center">{{ $project->title }}</span>
                            @endif
                            <span class="absolute inset-y-0 left-0 w-1 brand-bar opacity-0 group-hover:opacity-100 transition" aria-hidden="true"></span>
                        </a>

                        <div @class([
                            'relative flex flex-1 flex-col border-t border-white/10 bg-ink-900',
                            $wide ? 'p-6 sm:p-8 lg:border-t-0 lg:border-l border-white/10' : 'p-5 sm:p-6',
                        ])>
                            <span class="pointer-events-none absolute right-3 top-2 font-display font-extrabold text-6xl sm:text-7xl leading-none text-white/[0.04] select-none" aria-hidden="true">{{ $number }}</span>

                            <p class="relative flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.22em] text-brand-300">
                                <span class="min-w-0 truncate">{{ $project->tag }}</span>
                                <span class="ml-auto shrink-0 text-steel-400 tracking-widest">№ {{ $number }}</span>
                            </p>

                            <h2 @class([
                                'relative mt-3 font-display font-extrabold uppercase text-white leading-[1.05]',
                                $wide ? 'text-2xl sm:text-3xl lg:text-4xl' : 'text-xl sm:text-2xl',
                            ])>
                                <a href="{{ $project->url() }}" class="hover:text-brand-300 transition">{{ $project->title }}</a>
                            </h2>

                            @if ($project->text)
                                <p class="relative mt-3 text-sm text-steel-300 leading-relaxed line-clamp-3">{{ $project->text }}</p>
                            @endif

                            <div class="relative mt-auto pt-6 flex flex-wrap gap-2">
                                <a href="{{ $project->url() }}"
                                   class="inline-flex items-center gap-2 border border-white/20 hover:border-brand-500 text-white px-4 py-2.5 font-bold uppercase tracking-wider text-xs transition">
                                    Learn more <span aria-hidden="true">→</span>
                                </a>
                                <a href="{{ route('contact', ['product' => $project->title]) }}#quote"
                                   class="inline-flex items-center gap-2 btn-primary px-4 py-2.5 font-bold uppercase tracking-wider text-xs">
                                    Enquire
                                </a>
                                <a href="{{ $wa }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-2 border border-[#25D366]/40 hover:border-[#25D366] text-white px-4 py-2.5 font-bold uppercase tracking-wider text-xs transition">
                                    WhatsApp
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="sm:col-span-2 lg:col-span-3 border border-dashed border-white/15 p-12 text-center font-mono uppercase tracking-widest text-steel-400">No projects published yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <x-cta title="Your project could be next.">
        <x-cta-button href="{{ route('contact') }}#quote">Start a project</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_team_intl') }}" icon="☎" outline>Talk to our team</x-cta-button>
    </x-cta>
</x-layouts.site>
