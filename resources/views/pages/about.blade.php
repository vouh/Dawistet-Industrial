<x-layouts.site
    title="About | Dawistet Technology Industrial Company"
    description="One company for industrial insulation materials and installation in Kenya — Dawistet Technology Industrial Company.">

    <x-page-hero image="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=2000&q=80" kicker="About us">
        One company.<br /><span class="text-molten-500">Every</span> <span class="text-outline">degree.</span>
    </x-page-hero>

    {{-- WHO WE ARE --}}
    <section class="py-28 sm:py-36">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-14">
            <div class="lg:col-span-5">
                <p class="reveal font-mono text-xs uppercase tracking-mega text-molten-500">// Who we are</p>
                <h2 class="reveal mt-5 font-display font-extrabold uppercase text-5xl sm:text-6xl leading-[.9] text-white" data-delay="1">One company for industrial materials and installation.</h2>
            </div>
            <div class="lg:col-span-7 space-y-6 text-lg text-steel-300 leading-relaxed">
                <p class="reveal">Dawistet Technology Industrial Company supplies thermal insulation, refractory, acoustic and specialist insulation materials to industrial and commercial customers in Kenya.</p>
                <p class="reveal" data-delay="1">We also carry out the installation work: cladding, cyclones, boilers, ovens, fireplaces, incinerators and roofing. That means the people who specify your material are the same people who stand behind how it's fitted.</p>
                <p class="reveal" data-delay="2">No juggling suppliers and contractors. No finger-pointing. One accountable partner from enquiry to completion.</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-20 grid md:grid-cols-3 gap-4">
            <div class="reveal zoom md:col-span-2 relative aspect-[16/10] overflow-hidden cut-corner bg-ink-800">
                <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80" alt="Installation crew on an industrial site" class="img-cover" loading="lazy" />
            </div>
            <div class="reveal zoom relative aspect-[16/10] md:aspect-auto overflow-hidden bg-ink-800" data-delay="1">
                <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=900&q=80" alt="Engineer reviewing specifications" class="img-cover" loading="lazy" />
            </div>
        </div>
    </section>

    {{-- PRODUCT RANGE + STATS --}}
    <section class="bg-ink-900 py-28 sm:py-36 grid-bg cut-top">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-14">
            <div class="lg:col-span-5">
                <p class="reveal font-mono text-xs uppercase tracking-mega text-molten-500">// Our product range</p>
                <h2 class="reveal mt-5 font-display font-extrabold uppercase text-5xl sm:text-6xl leading-[.9] text-white" data-delay="1">Four categories. Most of your heat, insulation and noise problems.</h2>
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
                <p class="font-display font-extrabold text-8xl text-white" data-count="4">0</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest text-steel-400">Product categories</p>
            </div>
            <div class="reveal border border-white/10 p-8" data-delay="1">
                <p class="font-display font-extrabold text-8xl text-white" data-count="7">0</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest text-steel-400">Installation services</p>
            </div>
            <div class="reveal bg-molten-500 text-ink-950 p-8" data-delay="2">
                <p class="font-display font-extrabold text-8xl">1</p>
                <p class="mt-2 font-mono text-xs uppercase tracking-widest">Partner, enquiry to completion</p>
            </div>
        </div>
    </section>

    {{-- VALUES --}}
    <section class="py-28 sm:py-36">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <p class="reveal font-mono text-xs uppercase tracking-mega text-molten-500">// Why clients choose us</p>
            <h2 class="reveal mt-5 font-display font-extrabold uppercase text-5xl sm:text-7xl leading-[.9] text-white max-w-4xl" data-delay="1">Specified right. Installed right. <span class="text-molten-500">First time.</span></h2>
            <div class="mt-16 grid md:grid-cols-3 gap-4">
                @foreach ([
                    ['A', 'Technical accuracy', 'Every material is matched to its temperature rating, density and thickness — confirmed against the datasheet.'],
                    ['B', 'Single point of contact', 'Supply and installation under one roof. One quote, one schedule, one team accountable for the result.'],
                    ['C', 'Built to last', 'Proper finishing and cladding protects insulation from weather and wear, so your system keeps performing.'],
                ] as [$letter, $title, $text])
                    <article class="reveal group border border-white/10 p-8 hover:border-molten-500 transition" @if ($loop->index) data-delay="{{ $loop->index }}" @endif>
                        <span class="w-12 h-12 grid place-items-center bg-molten-500 text-ink-950 font-display font-extrabold text-xl cut-corner-sm">{{ $letter }}</span>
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
