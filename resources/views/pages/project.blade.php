@php($wa = 'https://wa.me/'.config('site.phone_intl').'?text='.rawurlencode("Hi Dawistet, I saw your {$project->title} project and I'd like something similar."))
<x-layouts.site
    :title="$project->title.' | Dawistet Industrial Projects — Kenya'"
    :description="Str::limit(($project->text ?: $project->tag.' project').' Completed by Dawistet Industrial (Dawistet Technology Industrial Limited) in Kenya.', 155)"
    :keywords="[$project->title.' Kenya', $project->tag.' Kenya', 'Dawistet projects', 'Dawistet Industrial portfolio']"
    :image="$project->image_url"
    :schema="[\App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Projects' => route('projects'), $project->title => $project->url()])]">

    <section class="pt-24 sm:pt-28 pb-16 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <nav class="font-mono text-xs uppercase tracking-widest text-steel-400" aria-label="Breadcrumb">
                <a href="{{ route('projects') }}" class="hover:text-brand-300">Projects</a>
                <span class="mx-2 text-gold-400" aria-hidden="true">/</span>
                <span class="text-steel-300" aria-current="page">{{ $project->title }}</span>
            </nav>

            {{-- Same layout pattern as the service detail page: photo + sticky enquiry panel. --}}
            <div class="mt-6 grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                <div class="lg:col-span-7">
                    <div class="keep-dark relative aspect-[16/10] sm:aspect-[4/3] overflow-hidden bg-ink-900 border border-white/10 img-fallback">
                        @if ($project->image_url)
                            <img src="{{ $project->image_url }}" alt="{{ $project->alt ?: $project->title }}" class="absolute inset-0 img-cover" fetchpriority="high" decoding="async" />
                        @endif
                        <div class="absolute inset-x-0 top-0 h-1.5 brand-bar"></div>
                    </div>
                </div>

                <aside class="lg:col-span-5 lg:sticky lg:top-24 keep-dark bg-ink-900 border border-white/10 p-5 sm:p-7">
                    <p class="font-mono text-xs uppercase tracking-widest text-brand-400">{{ $project->tag }}</p>
                    <h1 class="mt-2 font-display font-extrabold uppercase text-[1.75rem] min-[380px]:text-3xl sm:text-4xl leading-[1.05] text-white">{{ $project->title }}</h1>
                    @if ($project->text)
                        <p class="mt-4 text-steel-300 leading-relaxed">{{ $project->text }}</p>
                    @endif

                    <div class="mt-6 grid grid-cols-2 gap-2">
                        <a href="{{ route('contact', ['product' => $project->title]) }}#quote"
                           class="btn-primary inline-flex items-center justify-center gap-2 px-5 py-3.5 font-bold uppercase tracking-wider text-sm cut-corner-sm">
                            Enquire <span aria-hidden="true">→</span>
                        </a>
                        <a href="{{ $wa }}" target="_blank" rel="noopener"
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
                    <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white">About this project</h2>
                    <p class="mt-4 text-steel-300 leading-relaxed text-base sm:text-lg whitespace-pre-line">{{ $project->text ?: "A {$project->tag} installation completed by the Dawistet Industrial crew. Get in touch for a similar job — we’ll visit the site, recommend the right materials and give you a quote." }}</p>
                </div>

                <div class="lg:col-span-5 keep-dark bg-ink-900 border border-white/10 border-l-4 border-l-brand-500 p-5 sm:p-6">
                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="font-mono text-[11px] uppercase tracking-widest text-steel-400">Category</dt>
                            <dd class="mt-1 font-semibold text-white">{{ $project->tag }}</dd>
                        </div>
                        <div>
                            <dt class="font-mono text-[11px] uppercase tracking-widest text-steel-400">Installed by</dt>
                            <dd class="mt-1 font-semibold text-white">Dawistet crew</dd>
                        </div>
                    </dl>
                    <p class="mt-5 text-steel-300 text-sm leading-relaxed">Want something like this on your site? Tell us about the job and we’ll get back with a quote.</p>
                </div>
            </div>

            @if ($others->isNotEmpty())
                <div class="mt-16 sm:mt-20">
                    <div class="flex items-end justify-between gap-4 mb-5">
                        <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white leading-none">More projects</h2>
                        <a href="{{ route('projects') }}" class="font-bold uppercase tracking-wider text-xs text-brand-400 hover:text-brand-300 transition">All projects →</a>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-4">
                        @foreach ($others as $other)
                            <a href="{{ $other->url() }}" class="keep-dark group border border-white/10 hover:border-brand-500 bg-ink-900 overflow-hidden transition">
                                <div class="relative aspect-[16/10] bg-ink-950 overflow-hidden img-fallback">
                                    @if ($other->image_url)
                                        <img src="{{ $other->image_url }}" alt="" class="absolute inset-0 img-cover transition duration-500 group-hover:scale-105" loading="lazy" decoding="async" />
                                    @endif
                                </div>
                                <div class="p-4">
                                    <p class="font-mono text-[11px] uppercase tracking-widest text-brand-300">{{ $other->tag }}</p>
                                    <p class="mt-1 font-display font-extrabold uppercase text-base text-white group-hover:text-brand-300 transition">{{ $other->title }}</p>
                                    <p class="mt-2 text-xs font-bold uppercase tracking-wider text-brand-400">Learn more →</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <x-cta title="Your project could be next.">
        <x-cta-button href="{{ route('contact') }}#quote">Start a project</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_team_intl') }}" icon="☎" outline>Talk to our team</x-cta-button>
    </x-cta>
</x-layouts.site>
