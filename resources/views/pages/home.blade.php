<x-layouts.site
    title="Dawistet Industrial | Insulation, Refractory & Industrial Installation — Kenya"
    description="Dawistet Technology Industrial Limited supplies thermal, refractory and acoustic insulation materials and installs boilers, cladding, cyclones, incinerators, ovens and roofing across Kenya.">

    {{-- HERO --}}
    <section class="keep-dark relative min-h-[100svh] flex items-end overflow-hidden cut-bottom bg-ink-900">
        <img src="https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=2000&q=80" alt="" class="absolute inset-0 img-cover opacity-55" />
        <div class="absolute inset-0 bg-linear-to-t from-ink-950 via-ink-950/70 to-ink-950/20"></div>
        <div class="absolute inset-0 heat-glow"></div>

        <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 pt-40 pb-32 sm:pb-40">
            <p class="reveal font-mono text-xs sm:text-sm uppercase tracking-mega text-brand-300 flex items-center gap-3">
                <span class="w-10 h-0.5 bg-gold-400"></span> Supply · Engineer · Install
            </p>
            <h1 class="reveal mt-6 font-display font-extrabold uppercase leading-[.95] text-[11vw] sm:text-[8vw] lg:text-[6.5rem] text-white" data-delay="1">
                Built to<br /><span class="text-brand-400">take the</span> <span class="text-outline">heat.</span>
            </h1>
            <div class="reveal mt-10 grid lg:grid-cols-12 gap-8 items-end" data-delay="2">
                <p class="lg:col-span-6 text-lg sm:text-xl text-steel-200 leading-relaxed max-w-xl">
                    Thermal, refractory and acoustic insulation materials — plus the crews that install them. Boilers, furnaces, cladding, cyclones and ovens, handled by one partner from enquiry to completion.
                </p>
                <div class="lg:col-span-6 flex flex-wrap gap-4 lg:justify-end">
                    <a href="{{ route('contact') }}#quote" class="btn-primary inline-flex items-center gap-3 font-bold uppercase tracking-wider px-8 py-5 cut-corner-sm transition-colors">
                        Get a Quote <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('products') }}" class="inline-flex items-center gap-3 border border-white/25 text-white hover:border-white font-bold uppercase tracking-wider px-8 py-5 transition">
                        View Products
                    </a>
                </div>
            </div>
        </div>

        <div class="hidden lg:flex absolute right-6 top-1/2 -translate-y-1/2 flex-col gap-3 font-mono text-[11px] uppercase tracking-widest text-steel-400">
            <span class="[writing-mode:vertical-rl] rotate-180">Rated to 1750°C — Maxheat A</span>
        </div>
    </section>

    {{-- MARQUEE --}}
    @php($marquee = ['Rockwool', 'Ceramic Fibre', 'Fire Bricks', 'Maxheat K & A', 'Vermiculite', 'Armaflex', 'Acoustic Foam', 'Cladding Sheets', 'Gland Packing', 'Fondu Cement'])
    <section class="keep-dark relative -mt-10 z-10 bg-brand-600 text-white py-5 -rotate-1 overflow-hidden" aria-label="What we supply">
        {{-- Two identical runs so the loop is seamless; each item is followed by a gold gear (from the logo). --}}
        <div class="marquee-track font-display font-extrabold uppercase text-3xl sm:text-4xl whitespace-nowrap">
            @foreach ([false, true] as $copy)
                <span class="flex items-center" @if ($copy) aria-hidden="true" @endif>
                    @foreach ($marquee as $item)
                        <span class="px-5">{{ $item }}</span>
                        <svg class="w-[.8em] h-[.8em] shrink-0 text-gold-400" viewBox="0 0 24 24" aria-hidden="true">
                            <g fill="currentColor">
                                <circle cx="12" cy="12" r="7.2" />
                                @foreach (range(0, 315, 45) as $angle)
                                    <rect x="10.4" y="1.2" width="3.2" height="5" rx=".7" transform="rotate({{ $angle }} 12 12)" />
                                @endforeach
                            </g>
                            <circle cx="12" cy="12" r="3.1" class="fill-brand-600" />
                        </svg>
                    @endforeach
                </span>
            @endforeach
        </div>
    </section>

    {{-- ABOUT / STATS --}}
    <section class="relative py-28 sm:py-36">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-14 items-center">
            <div class="lg:col-span-6">
                <p class="reveal font-mono text-xs uppercase tracking-mega text-brand-400">// About Dawistet</p>
                <h2 class="reveal mt-5 font-display font-extrabold uppercase text-4xl sm:text-6xl leading-[1] text-white" data-delay="1">
                    One partner.<br />Materials <span class="text-brand-400">+</span> install.
                </h2>
                <p class="reveal mt-8 text-lg text-steel-300 leading-relaxed max-w-xl" data-delay="2">
                    Dawistet Technology Industrial Limited supplies thermal insulation, refractory, acoustic and specialist insulation materials, and delivers technical installations for industrial and commercial clients across Kenya.
                </p>
                <p class="reveal mt-4 text-lg text-steel-300 leading-relaxed max-w-xl" data-delay="2">
                    Whether you need the right material for a furnace lining or a team to install a boiler, cladding or incinerator — you deal with one company, start to finish.
                </p>
                <a href="{{ route('about') }}" class="reveal mt-10 inline-flex items-center gap-3 text-white font-bold uppercase tracking-wider border-b-2 border-gold-400 pb-1 hover:text-brand-300 transition" data-delay="3">
                    Our story <span aria-hidden="true">→</span>
                </a>
            </div>
            <div class="lg:col-span-6 relative">
                <div class="reveal zoom relative aspect-[4/5] overflow-hidden cut-corner bg-ink-800">
                    <img src="https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=80" alt="Technician working on industrial equipment" class="img-cover" loading="lazy" />
                    <div class="absolute inset-0 bg-linear-to-t from-ink-950/80 to-transparent"></div>
                </div>
                <div class="reveal absolute -bottom-8 -left-4 sm:-left-10 bg-ink-800 border border-white/10 p-6 sm:p-8 w-[85%] sm:w-80" data-delay="2">
                    <div class="brand-bar h-1.5 -mt-6 sm:-mt-8 -mx-6 sm:-mx-8 mb-6"></div>
                    <p class="font-mono text-xs uppercase tracking-widest text-steel-400">Peak service rating</p>
                    <p class="font-display font-extrabold text-6xl text-white mt-2"><span data-count="1750">0</span><span class="text-brand-400">°C</span></p>
                    <p class="text-steel-400 mt-2 text-sm">Maxheat A high-alumina castable for the most severe furnace duty.</p>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-28 grid grid-cols-2 lg:grid-cols-4 border-t border-l border-white/10">
            <div class="reveal p-8 border-r border-b border-white/10">
                <p class="font-display font-extrabold text-6xl sm:text-7xl text-white" data-count="4">0</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest text-steel-400">Product categories</p>
            </div>
            <div class="reveal p-8 border-r border-b border-white/10" data-delay="1">
                <p class="font-display font-extrabold text-6xl sm:text-7xl text-white" data-count="7">0</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest text-steel-400">Installation services</p>
            </div>
            <div class="reveal p-8 border-r border-b border-white/10" data-delay="2">
                <p class="font-display font-extrabold text-6xl sm:text-7xl text-white" data-count="20" data-suffix="+">0</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest text-steel-400">Materials in stock</p>
            </div>
            <div class="reveal p-8 border-r border-b border-white/10 keep-dark bg-brand-600 text-white" data-delay="3">
                <p class="font-display font-extrabold text-6xl sm:text-7xl">1</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest">Partner, enquiry → completion</p>
            </div>
        </div>
    </section>

    {{-- PRODUCT CATEGORIES --}}
    <section class="relative bg-ink-900 py-28 sm:py-36 cut-top">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">
                <div>
                    <p class="reveal font-mono text-xs uppercase tracking-mega text-brand-400">// Product range</p>
                    <h2 class="reveal mt-5 font-display font-extrabold uppercase text-4xl sm:text-6xl leading-[1] text-white" data-delay="1">Materials that<br />hold the line.</h2>
                </div>
                <a href="{{ route('products') }}" class="reveal inline-flex items-center gap-3 text-white font-bold uppercase tracking-wider border-b-2 border-gold-400 pb-1 hover:text-brand-300 transition self-start lg:self-auto">All products →</a>
            </div>

            <div class="mt-16 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ([
                    ['thermal', 'Thermal Insulation', 'Rockwool, ceramic fibre, fibreglass, PE foam, vermiculite.', '1513828583688-c52646db42da', 'Thermal insulation on industrial pipework'],
                    ['refractory', 'Refractory Materials', 'Fire bricks, castables, mortar, Fondu cement, perlite.', '1558618666-fcd25c85cd64', 'High-temperature furnace'],
                    ['acoustic', 'Acoustic Insulation', 'Acoustic foam, polyethylene foam, styrofoam.', '1497366216548-37526070297c', 'Industrial facility interior'],
                    ['accessories', 'Accessories', 'Armaflex, ceramic tape & rope, gaskets, cladding sheets.', '1530124566582-a618bc2615dc', 'Industrial fittings and accessories'],
                ] as [$hash, $title, $blurb, $photo, $alt])
                    <a href="{{ route('products') }}#{{ $hash }}" class="keep-dark reveal zoom group relative h-[440px] overflow-hidden bg-ink-800 cut-corner" @if ($loop->index) data-delay="{{ $loop->index }}" @endif>
                        <img src="https://images.unsplash.com/photo-{{ $photo }}?auto=format&fit=crop&w=900&q=80" alt="{{ $alt }}" class="img-cover" loading="lazy" />
                        <div class="absolute inset-0 bg-linear-to-t from-ink-950 via-ink-950/50 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-7">
                            <span class="font-mono text-xs text-brand-300">0{{ $loop->iteration }}</span>
                            <h3 class="font-display font-extrabold uppercase text-3xl text-white mt-1">{{ $title }}</h3>
                            <p class="text-steel-300 text-sm mt-2">{{ $blurb }}</p>
                            <span class="mt-5 w-10 h-10 grid place-items-center bg-white/10 group-hover:bg-brand-600 group-hover:text-brand-50 text-white transition">→</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SERVICES LIST --}}
    <section class="keep-dark relative py-28 sm:py-36 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=2000&q=80" alt="" class="absolute inset-0 img-cover opacity-20" loading="lazy" />
        <div class="absolute inset-0 bg-linear-to-r from-ink-950 via-ink-950/95 to-ink-950/70"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-14">
            <div class="lg:col-span-5 lg:sticky lg:top-32 self-start">
                <p class="reveal font-mono text-xs uppercase tracking-mega text-brand-400">// Engineering &amp; installation</p>
                <h2 class="reveal mt-5 font-display font-extrabold uppercase text-4xl sm:text-6xl leading-[1] text-white" data-delay="1">We don't just supply it.<br /><span class="text-brand-400">We install it.</span></h2>
                <p class="reveal mt-8 text-lg text-steel-300 max-w-md" data-delay="2">Our installation crews turn materials into working systems — specified correctly, fitted properly, and signed off.</p>
                <a href="{{ route('services') }}" class="reveal btn-primary mt-10 inline-flex items-center gap-3 font-bold uppercase tracking-wider px-8 py-5 cut-corner-sm transition-colors" data-delay="3">All services →</a>
            </div>
            <ol class="lg:col-span-7 border-t border-white/10">
                @foreach (collect(config('site.services'))->whereNotNull('summary') as $service)
                    <li class="reveal"><a href="{{ route('services') }}#{{ $service['id'] }}" class="group flex items-start gap-6 py-7 border-b border-white/10 hover:pl-3 transition-all">
                        <span class="font-mono text-sm text-brand-400 pt-2">0{{ $loop->iteration }}</span>
                        <span class="flex-1"><span class="block font-display font-bold uppercase text-3xl sm:text-4xl text-white group-hover:text-brand-300 transition">{{ $service['title'] }}</span><span class="block mt-2 text-steel-400">{{ $service['summary'] }}</span></span>
                        <span class="text-2xl text-steel-400 group-hover:text-brand-400 group-hover:translate-x-1 transition pt-2">↗</span></a></li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- PROCESS --}}
    <section class="bg-ink-900 py-28 sm:py-36">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <p class="reveal font-mono text-xs uppercase tracking-mega text-brand-400">// How we work</p>
            <h2 class="reveal mt-5 font-display font-extrabold uppercase text-4xl sm:text-6xl leading-[1] text-white max-w-3xl" data-delay="1">Enquiry to completion. No hand-offs.</h2>
            <div class="mt-16 grid md:grid-cols-2 lg:grid-cols-4 gap-px bg-white/10 border border-white/10">
                @foreach ([
                    ['Assess', 'We review your operating temperatures, environment and site conditions.'],
                    ['Specify', 'The right material, thickness, density and temperature rating — with a clear quote.'],
                    ['Supply', 'Materials delivered from stock, ready for your team or ours.'],
                    ['Install', 'Our crews fit, finish and hand over — one accountable partner throughout.'],
                ] as [$step, $text])
                    <div class="reveal bg-ink-900 p-8 hover:bg-ink-800 transition" @if ($loop->index) data-delay="{{ $loop->index }}" @endif>
                        <p class="font-display font-extrabold text-7xl text-outline-gold">0{{ $loop->iteration }}</p>
                        <h3 class="mt-6 font-display font-bold uppercase text-2xl text-white">{{ $step }}</h3>
                        <p class="mt-3 text-steel-400">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta title="Got a job that runs hot? Let's talk.">
        <x-cta-button href="{{ route('contact') }}#quote">Request a Quote</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_intl') }}" icon="☎" outline>Call {{ config('site.phone') }}</x-cta-button>
    </x-cta>
</x-layouts.site>
