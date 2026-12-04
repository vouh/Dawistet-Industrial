<x-layouts.site
    title="About | Dawistet Technology Industrial Limited"
    description="One company for industrial insulation materials and installation in Kenya — Dawistet Technology Industrial Limited."
    keywords="about Dawistet, Dawistet Technology Industrial Limited, insulation company Kenya, refractory company Nairobi, industrial installation contractors Kenya"
    :schema="[\App\Support\Seo::breadcrumbs(['Home' => route('home'), 'About' => route('about')])]">

    <h1 class="sr-only">About Dawistet</h1>

    {{-- WHO WE ARE --}}
    <section class="pt-24 sm:pt-28 pb-14 sm:pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-14">
            <div class="lg:col-span-5">
                <h2 class="reveal font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-5xl leading-[1] text-white" data-delay="1">One company for industrial materials and installation.</h2>
                <figure class="reveal keep-dark relative mt-8 aspect-[4/3] overflow-hidden bg-ink-900 border border-white/10" data-delay="2">
                    <img src="{{ asset('images/boiler-installation.webp') }}" alt="Dawistet crew on a boiler installation" class="img-cover" loading="lazy" />
                    <div class="absolute inset-x-0 bottom-0 h-1.5 brand-bar"></div>
                </figure>
            </div>
            <div class="lg:col-span-7 space-y-6 text-lg text-steel-300 leading-relaxed">
                <p class="reveal">Dawistet Technology Industrial Limited supplies thermal insulation, refractory, acoustic and specialist insulation materials to industrial and commercial customers in Kenya.</p>
                <p class="reveal" data-delay="1">We also carry out the installation work: cladding, cyclones, boilers, ovens, fireplaces, incinerators and roofing. That means the people who specify your material are the same people who stand behind how it's fitted.</p>
                <p class="reveal" data-delay="2">No juggling suppliers and contractors. No finger-pointing. One accountable partner from enquiry to completion.</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-16 sm:mt-20">
            <div class="reveal relative grid lg:grid-cols-12 gap-3 sm:gap-4 items-stretch">
                {{-- Lead shot: wide install photo, framed to keep the tech in view --}}
                <figure class="lg:col-span-8 relative overflow-hidden bg-ink-900 border border-white/10 group">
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
                    <figure class="relative flex-1 overflow-hidden bg-ink-900 border border-white/10 group min-h-[280px] sm:min-h-[320px]">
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
    </x-cta>
</x-layouts.site>
