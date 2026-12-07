<x-layouts.site
    title="About Dawistet Industrial | Dawistet Technology Industrial Limited"
    description="About Dawistet Industrial (Dawistet Technology Industrial Limited) — one company for industrial insulation materials and installation across Kenya."
    :keywords="['about Dawistet', 'Dawistet', 'Dawistet Industrial', 'Dawistet Technology Industrial Limited', 'insulation company Kenya', 'refractory company Nairobi', 'industrial installation contractors Kenya']"
    :schema="[\App\Support\Seo::breadcrumbs(['Home' => route('home'), 'About' => route('about')])]">

    <h1 class="sr-only">About Dawistet</h1>

    {{-- WHO WE ARE — editorial split: photo + story fill one composition --}}
    <section class="pt-24 sm:pt-28 pb-14 sm:pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="reveal mb-8 sm:mb-10 max-w-4xl">
                <p class="font-mono text-[10px] sm:text-xs uppercase tracking-[0.28em] text-brand-400">Who we are</p>
                <h2 class="mt-3 font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-5xl lg:text-[3.25rem] leading-[0.95] text-white">
                    One company for industrial materials <span class="text-brand-400">and</span> installation.
                </h2>
            </div>

            <div class="grid lg:grid-cols-12 gap-4 lg:gap-5 items-stretch">
                <figure class="reveal keep-dark relative lg:col-span-7 min-h-[300px] sm:min-h-[380px] lg:min-h-[520px] overflow-hidden bg-ink-900 group cut-corner">
                    <img src="{{ asset('images/roof-ventilators.webp') }}"
                         alt="Industrial roof turbine ventilators installed on corrugated metal roofing"
                         class="absolute inset-0 img-cover transition duration-700 group-hover:scale-[1.04]"
                         loading="lazy" decoding="async" />
                    <div class="absolute inset-0 bg-linear-to-t from-ink-950/85 via-ink-950/15 to-transparent pointer-events-none"></div>
                    <div class="absolute inset-x-0 top-0 h-1.5 brand-bar z-10"></div>
                    <figcaption class="absolute inset-x-0 bottom-0 z-10 p-5 sm:p-7">
                        <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-brand-400">Supply + install</p>
                        <p class="mt-1 font-display font-extrabold uppercase text-lg sm:text-2xl text-white leading-tight max-w-md">
                            The crew that specifies it is the crew that fits it
                        </p>
                    </figcaption>
                </figure>

                <div class="lg:col-span-5 flex flex-col gap-3 sm:gap-4">
                    <article class="reveal flex-1 border border-white/10 bg-ink-900/40 p-5 sm:p-6 relative overflow-hidden">
                        <span class="absolute left-0 top-0 bottom-0 w-1 bg-brand-500" aria-hidden="true"></span>
                        <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-brand-400 pl-3">Materials</p>
                        <p class="mt-3 pl-3 text-base sm:text-lg text-steel-200 leading-relaxed">
                            Thermal insulation, refractory, acoustic and specialist materials for industrial and commercial sites across Kenya.
                        </p>
                    </article>
                    <article class="reveal flex-1 border border-white/10 bg-ink-900/40 p-5 sm:p-6 relative overflow-hidden" data-delay="1">
                        <span class="absolute left-0 top-0 bottom-0 w-1 bg-brand-500" aria-hidden="true"></span>
                        <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-brand-400 pl-3">Installation</p>
                        <p class="mt-3 pl-3 text-base sm:text-lg text-steel-200 leading-relaxed">
                            Cladding, cyclones, boilers, ovens, fireplaces, incinerators and roofing — specified and fitted by the same team.
                        </p>
                    </article>
                    <article class="reveal keep-dark flex-1 bg-brand-600 text-white p-5 sm:p-6 cut-corner-sm" data-delay="2">
                        <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-white/70">Accountability</p>
                        <p class="mt-3 font-display font-extrabold uppercase text-xl sm:text-2xl leading-tight">
                            One partner. Enquiry to completion.
                        </p>
                        <p class="mt-3 text-sm sm:text-base text-white/85 leading-relaxed">
                            No juggling suppliers and contractors. No finger-pointing.
                        </p>
                        <a href="{{ route('contact') }}#quote" class="mt-5 inline-flex btn-primary bg-ink-950 hover:bg-ink-900 text-white px-4 py-2.5 font-bold uppercase tracking-wider text-xs">
                            Request a quote →
                        </a>
                    </article>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-16 sm:mt-20">
            <div class="reveal relative grid lg:grid-cols-12 gap-3 sm:gap-4 items-stretch">
                {{-- Lead shot: wide install photo, framed to keep the tech in view --}}
                <figure class="keep-dark lg:col-span-8 relative overflow-hidden bg-ink-900 border border-white/10 group">
                    <div class="brand-bar h-1.5 absolute inset-x-0 top-0 z-10"></div>
                    <div class="relative aspect-[4/3] sm:aspect-[16/10]">
                        <img src="{{ asset('images/40.webp') }}"
                             alt="Dawistet technician installing panels on site"
                             class="absolute inset-0 w-full h-full object-cover object-[center_20%] transition duration-700 group-hover:scale-[1.03]"
                             loading="lazy" />
                        <div class="absolute inset-0 bg-linear-to-t from-ink-950/80 via-transparent to-transparent pointer-events-none"></div>
                    </div>
                    <figcaption class="absolute inset-x-0 bottom-0 z-10 p-4 sm:p-6 flex items-end justify-between gap-4">
                        <div>
                            <p class="font-mono text-[10px] sm:text-xs uppercase tracking-[0.22em] text-brand-400">On site</p>
                            <p class="mt-1 font-display font-extrabold uppercase text-base sm:text-xl text-white leading-tight">Materials fitted by our own crews</p>
                        </div>
                    </figcaption>
                </figure>

                {{-- Tall second shot + pull quote stack --}}
                <div class="lg:col-span-4 flex flex-col gap-3 sm:gap-4" data-delay="1">
                    <figure class="keep-dark relative flex-1 overflow-hidden bg-ink-900 border border-white/10 group min-h-[280px] sm:min-h-[320px]">
                        <div class="absolute -left-px top-6 bottom-6 w-1 bg-brand-500 z-10" aria-hidden="true"></div>
                        <div class="relative h-full min-h-[280px] sm:min-h-[320px] aspect-[3/4] lg:aspect-auto mx-auto lg:mx-0 w-full max-w-md lg:max-w-none">
                            <img src="{{ asset('images/42.webp') }}"
                                 alt="Technician finishing a fire-brick incinerator"
                                 class="absolute inset-0 w-full h-full object-cover object-top transition duration-700 group-hover:scale-[1.03]"
                                 loading="lazy" />
                            <div class="absolute inset-0 bg-linear-to-t from-ink-950/75 via-transparent to-ink-950/20 pointer-events-none"></div>
                        </div>
                        <figcaption class="absolute inset-x-0 bottom-0 z-10 p-4 sm:p-5">
                            <p class="font-mono text-[10px] sm:text-xs uppercase tracking-[0.22em] text-brand-400">Installation</p>
                            <p class="mt-1 font-display font-extrabold uppercase text-sm sm:text-base text-white leading-tight">Firebrick &amp; plant work, done right</p>
                        </figcaption>
                    </figure>

                    <div class="keep-dark relative overflow-hidden bg-brand-600 text-white p-5 sm:p-6 cut-corner-sm">
                        <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-white/70">How we work</p>
                        <p class="mt-2 font-display font-extrabold uppercase text-lg sm:text-xl leading-tight">Supply + install. One team. One standard.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PRODUCT RANGE + STATS --}}
    <section class="bg-ink-900 py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-14">
            <div class="lg:col-span-5">
                <h2 class="reveal font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-5xl leading-[1] text-white" data-delay="1">Four categories. Most of your heat, insulation and noise problems.</h2>
            </div>
            <div class="lg:col-span-7 grid sm:grid-cols-2 gap-px bg-white/10 border border-white/10">
                @foreach ([
                    ['Thermal Insulation', 'Rockwool, ceramic fibre and fibreglass blankets, PE foam, vermiculite, roof ventilation.'],
                    ['Refractory', 'Fire bricks, refractory mortar and cement, Fondu cement, Maxheat K and A, perlite.'],
                    ['Acoustic', 'Acoustic foam, polyethylene foam and styrofoam for sound control.'],
                    ['Accessories', 'Armaflex, ceramic tape and rope, gaskets, gland packing, cladding sheets.'],
                ] as [$title, $text])
                    <div class="reveal bg-ink-900 p-7" @if ($loop->index) data-delay="{{ $loop->index }}" @endif>
                        <h3 class="font-display font-bold uppercase text-2xl text-white">{{ $title }}</h3>
                        <p class="mt-3 text-steel-400">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-20 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="reveal border border-white/10 p-8">
                <p class="font-display font-extrabold text-6xl sm:text-8xl text-white" data-count="4">0</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest text-steel-400">Product categories</p>
            </div>
            <div class="reveal border border-white/10 p-8" data-delay="1">
                <p class="font-display font-extrabold text-6xl sm:text-8xl text-white" data-count="7">0</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest text-steel-400">Installation services</p>
            </div>
            <div class="keep-dark reveal bg-brand-600 text-white p-8" data-delay="2">
                <p class="font-display font-extrabold text-6xl sm:text-8xl">1</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest">Partner, enquiry to completion</p>
            </div>
        </div>
    </section>

    {{-- VALUES --}}
    <section class="py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <h2 class="reveal font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-5xl leading-[1] text-white max-w-4xl" data-delay="1">Specified right. Installed right. <span class="text-brand-400">First time.</span></h2>
            <div class="mt-10 grid md:grid-cols-3 gap-4">
                @foreach ([
                    ['A', 'Technical accuracy', 'Every material is matched to its temperature rating, density and thickness — confirmed against the datasheet.'],
                    ['B', 'Single point of contact', 'Supply and installation under one roof. One quote, one schedule, one team accountable for the result.'],
                    ['C', 'Built to last', 'Proper finishing and cladding protects insulation from weather and wear, so your system keeps performing.'],
                ] as [$letter, $title, $text])
                    <article class="reveal group border border-white/10 p-8 hover:border-brand-500 transition" @if ($loop->index) data-delay="{{ $loop->index }}" @endif>
                        <span class="w-12 h-12 grid place-items-center bg-gold-400 text-brand-950 font-display font-extrabold text-xl cut-corner-sm">{{ $letter }}</span>
                        <h3 class="mt-8 font-display font-bold uppercase text-3xl text-white">{{ $title }}</h3>
                        <p class="mt-3 text-steel-400">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta title="Work with one partner from start to finish.">
        <x-cta-button href="{{ route('contact') }}#quote">Request a Quote</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_team_intl') }}" icon="☎" outline>Talk to our team</x-cta-button>
    </x-cta>
</x-layouts.site>
