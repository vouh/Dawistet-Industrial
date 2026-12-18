@php
    $categories = \App\Models\Category::ordered()
        ->withCount(['products' => fn ($q) => $q->published()])
        ->get();

    $shopProducts = \App\Models\Product::published()->orderByDesc('is_hot')->ordered()->limit(10)->get();

    $homeServices = \App\Models\Service::published()->ordered()->limit(5)->get();
    $featuredService = $homeServices->first();
    $sideServices = $homeServices->slice(1, 3)->values();

    $recentProjects = \App\Models\Project::published()->latest()->limit(5)->get();
    $featuredProject = $recentProjects->first();
    $sideProjects = $recentProjects->slice(1)->values();

    $wa = 'https://wa.me/'.config('site.phone_intl');
@endphp
<x-layouts.site
    title="Dawistet Industrial | Insulation, Refractory & Installation — Kenya"
    description="Dawistet (Dawistet Technology Industrial Limited) supplies thermal, refractory and acoustic insulation materials and installs boilers, cladding, cyclones, incinerators, ovens and roofing across Kenya."
    :keywords="['Dawistet', 'Dawistet Industrial', 'Dawistet Technology Industrial Limited', 'insulation materials Kenya', 'rockwool Kenya', 'ceramic fibre blanket Kenya', 'fire bricks Nairobi', 'refractory castable Kenya', 'acoustic insulation Kenya', 'boiler insulation Kenya', 'industrial cladding Kenya', 'pizza oven builders Nairobi', 'incinerator construction Kenya']"
    image="images/boiler-installation.webp">

    {{-- Clear fixed Dawistet header --}}
    <style>
        .tm-promo { background: var(--brand, #cc4a0b); }
        html.light .tm-card { background: #fff; border-color: rgba(60,45,35,.12); }
        html.light .tm-card .tm-title { color: #1f1a17; }
        html.light .tm-card .tm-meta { color: #5f5a55; }
        html.light .tm-shell { background: #fbf8f5; }
        html.light .tm-panel { background: #fff; }
    </style>

    <div class="tm-shell">
        {{-- Full-screen hero: siphon boiler + enhanced roof insulation + enhanced pipe cladding --}}
        @php
            $heroSlides = [
                [
                    'image' => asset('images/hero-siphon-boiler.webp'),
                    'alt' => 'Industrial boiler with stainless cladding installed by Dawistet',
                    'title' => [
                        ['text' => 'Quality solution,', 'style' => ''],
                        ['text' => 'better', 'style' => 'brand', 'break' => true],
                        ['text' => 'tomorrow.', 'style' => 'outline'],
                    ],
                    'text' => 'We install and clad boilers and plant equipment. Supply, fit and finish under one team. From enquiry to a working system, you deal with Dawistet only.',
                    'cta' => 'services',
                ],
                [
                    'image' => asset('images/hero-roof-insulation.webp'),
                    'alt' => 'Roof and building insulation being installed on site',
                    'title' => [
                        ['text' => 'Insulate once,', 'style' => ''],
                        ['text' => 'perform', 'style' => 'brand', 'break' => true],
                        ['text' => 'for years.', 'style' => 'outline'],
                    ],
                    'text' => 'We supply thermal and acoustic insulation for roofs, walls and plant buildings, and our crews install it properly so heat and noise stay where they belong.',
                    'cta' => 'products',
                ],
                [
                    'image' => asset('images/hero-pipe-cladding.webp'),
                    'alt' => 'Finished metal cladding on insulated industrial pipework',
                    'title' => [
                        ['text' => 'Supply it.', 'style' => ''],
                        ['text' => 'Install', 'style' => 'brand', 'break' => true],
                        ['text' => 'it right.', 'style' => 'outline'],
                    ],
                    'text' => 'We clad and insulate pipes, ducts and vessels with a clean metal finish. Materials in stock, crews on site. One partner for products and installation.',
                    'cta' => 'services',
                ],
            ];
        @endphp
        <style>
            .home-hero-full {
                min-height: 100svh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding-top: 3.5rem;
            }
            @media (min-width: 768px) {
                .home-hero-full { padding-top: 5.75rem; }
            }
        </style>
        <section class="home-hero-full keep-dark relative overflow-hidden bg-ink-950"
                 x-data="heroSlider({{ count($heroSlides) }}, @js(collect($heroSlides)->pluck('title')->values()))"
                 :data-ready="ready ? '1' : null"
                 @keydown.left.window="prev()"
                 @keydown.right.window="next()">
            @foreach ($heroSlides as $slide)
                <div class="hero-slide absolute inset-0"
                     :class="slideClass({{ $loop->index }})">
                    <img src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}"
                         class="hero-slide-img absolute inset-0 img-cover opacity-80"
                         decoding="async"
                         @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif />
                </div>
            @endforeach
            <div class="absolute inset-0 bg-linear-to-t from-ink-950/85 via-ink-950/35 to-ink-950/20 pointer-events-none z-[2]"></div>
            <div class="absolute inset-0 heat-glow opacity-25 pointer-events-none z-[2]"></div>

            <div class="relative w-full max-w-4xl mx-auto px-4 sm:px-6 py-14 sm:py-20 text-center z-10">
                <div class="min-h-[5.5rem] sm:min-h-[7rem] lg:min-h-[8rem] flex items-center justify-center">
                    <h1 class="font-display font-extrabold uppercase leading-[1.02] text-[2.35rem] min-[400px]:text-4xl sm:text-5xl lg:text-6xl text-white"
                        :key="'title-'+i+'-'+tick"
                        x-html="titleHtml()">
                        Quality solution,<br /><span class="text-brand-400">better</span> <span class="text-outline">tomorrow.</span>
                    </h1>
                </div>
                <div class="mt-5 sm:mt-6 min-h-[5rem] sm:min-h-[5.5rem] relative">
                    @foreach ($heroSlides as $slide)
                        <p class="hero-copy text-sm sm:text-lg text-steel-200 leading-relaxed max-w-2xl mx-auto"
                           x-show="i === {{ $loop->index }}"
                           x-transition:enter="transition ease-out duration-500"
                           x-transition:enter-start="opacity-0"
                           x-transition:enter-end="opacity-100 translate-x-0"
                           x-bind:class="dir === 1 ? 'hero-copy-from-right' : 'hero-copy-from-left'"
                           x-transition:leave="transition ease-in duration-300 absolute inset-x-0 top-0"
                           x-transition:leave-start="opacity-100 translate-x-0"
                           x-transition:leave-end="opacity-0"
                           @if ($loop->first) style="display:block" @endif>
                            {{ $slide['text'] }}
                        </p>
                    @endforeach
                </div>

                @php
                    $heroCtas = collect($heroSlides)->map(fn ($s) => [
                        'href' => ($s['cta'] ?? 'products') === 'services' ? route('services') : route('products'),
                        'label' => ($s['cta'] ?? 'products') === 'services' ? 'View Services' : 'View Products',
                    ])->values();
                @endphp
                <div class="hero-ctas mt-8 sm:mt-10">
                    <a :href="(@js($heroCtas))[i].href" class="btn-primary hero-cta cut-corner-sm">
                        <span x-text="(@js($heroCtas))[i].label">{{ $heroCtas[0]['label'] }}</span>
                        <span aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('contact') }}#quote" class="hero-cta hero-cta-ghost">
                        Get a Quote
                    </a>
                </div>

                <a href="{{ config('site.maps_url') }}" target="_blank" rel="noopener"
                   class="mt-5 sm:mt-6 inline-flex items-center justify-center gap-2 text-sm text-steel-300 hover:text-white transition">
                    <svg class="w-4 h-4 text-brand-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-4.5 7-11a7 7 0 10-14 0c0 6.5 7 11 7 11z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                    <span class="underline underline-offset-4 decoration-white/25 hover:decoration-brand-400">{{ config('site.location') }}</span>
                </a>

                {{-- Mobile arrows sit with the dots; desktop uses left/right page arrows --}}
                <div class="mt-8 sm:mt-10 flex items-center justify-center gap-3">
                    <button type="button" @click="prev()"
                            class="md:hidden w-10 h-10 grid place-items-center bg-brand-600 hover:bg-brand-700 text-white transition"
                            aria-label="Previous slide">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <div class="flex items-center justify-center gap-2" role="tablist" aria-label="Hero slides">
                        @foreach ($heroSlides as $slide)
                            <button type="button" @click="go({{ $loop->index }})"
                                    class="h-1 transition-all duration-300"
                                    :class="i === {{ $loop->index }} ? 'w-8 bg-brand-500' : 'w-4 bg-white/35 hover:bg-white/60'"
                                    :aria-selected="(i === {{ $loop->index }}).toString()"
                                    aria-label="Slide {{ $loop->iteration }}"></button>
                        @endforeach
                    </div>
                    <button type="button" @click="next()"
                            class="md:hidden w-10 h-10 grid place-items-center bg-brand-600 hover:bg-brand-700 text-white transition"
                            aria-label="Next slide">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            {{-- Desktop: arrows on the left and right of the page --}}
            <button type="button" @click="prev()"
                    class="hero-arrow hero-arrow-prev hidden md:grid"
                    aria-label="Previous slide">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button type="button" @click="next()"
                    class="hero-arrow hero-arrow-next hidden md:grid"
                    aria-label="Next slide">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
            </button>
        </section>

        {{-- About us teaser — one image + three cards; full story on /about --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-10 sm:pt-12">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-4">
                <div>
                    <p class="font-mono text-[11px] uppercase tracking-[0.22em] text-brand-400">Who we are</p>
                    <h2 class="mt-1 font-display font-extrabold uppercase text-xl sm:text-2xl text-white leading-none">About Dawistet</h2>
                </div>
                <a href="{{ route('about') }}"
                   class="self-start inline-flex items-center gap-2 btn-primary px-4 py-2.5 font-bold uppercase tracking-wider text-xs shrink-0">
                    More about us <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="grid lg:grid-cols-12 gap-3 sm:gap-4 items-stretch">
                <a href="{{ route('about') }}"
                   class="lg:col-span-5 keep-dark relative min-h-[240px] sm:min-h-[320px] overflow-hidden bg-ink-900 group border border-white/10 hover:border-brand-500 transition">
                    <img src="{{ asset('images/roof-ventilators.webp') }}"
                         alt="Industrial roof turbine ventilators installed by Dawistet"
                         class="absolute inset-0 img-cover group-hover:scale-105 transition duration-700"
                         loading="lazy" decoding="async" />
                    <div class="absolute inset-0 bg-linear-to-t from-ink-950/85 via-ink-950/20 to-transparent"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
                        <p class="font-display font-extrabold uppercase text-lg sm:text-2xl text-white leading-tight max-w-sm">
                            One company for industrial materials <span class="text-brand-400">and</span> installation
                        </p>
                    </div>
                </a>

                <div class="lg:col-span-7 grid sm:grid-cols-3 gap-3 sm:gap-4">
                    @foreach ([
                        ['Materials', 'Thermal, refractory, acoustic and specialist insulation for industrial and commercial sites across Kenya.'],
                        ['Installation', 'Cladding, cyclones, boilers, ovens, incinerators and roofing — specified and fitted by the same team.'],
                        ['Accountability', 'One partner from enquiry to completion. No juggling suppliers and contractors.'],
                    ] as [$title, $text])
                        <article class="relative overflow-hidden border border-white/10 bg-ink-900/40 p-5 sm:p-6 flex flex-col">
                            <span class="absolute left-0 top-0 bottom-0 w-1 bg-brand-500" aria-hidden="true"></span>
                            <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-brand-400">0{{ $loop->iteration }}</p>
                            <h3 class="mt-2 font-display font-bold uppercase text-lg text-white">{{ $title }}</h3>
                            <p class="mt-2 text-sm text-steel-300 leading-relaxed">{{ $text }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 flex justify-center">
                <a href="{{ route('about') }}"
                   class="inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wider text-brand-400 hover:text-brand-300 transition">
                    Read our full story <span aria-hidden="true">→</span>
                </a>
            </div>
        </section>

        {{-- Why choose us — 3-per-screen manual scrollable photo cards (no auto-scroll) + typing animation --}}
        @php
            $whyCards = \App\Models\WhyChooseCard::ordered()->get();
            $typingWords = $whyCards->pluck('title')->values()->all();
        @endphp
        @if ($whyCards->isNotEmpty())
        <style>
            html.light .why-title { color: #1f1a17; }
            html.light .why-sub { color: #5f5a55; }
            html.light .why-arrow { border-color: rgba(31,26,23,.2); color: #1f1a17; }
            html.light .why-arrow:hover { border-color: #cc4a0b; background: #cc4a0b; color: #fff; }
            html.light .why-ghost { border-color: rgba(31,26,23,.25); color: #1f1a17; }
            html.light .why-ghost:hover { border-color: #cc4a0b; background: #cc4a0b; color: #fff; }
            .why-rail { scrollbar-width: none; -ms-overflow-style: none; }
            .why-rail::-webkit-scrollbar { display: none; }
        </style>
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-10 sm:pt-12"
                 x-data="{
                     words: @js($typingWords),
                     wordIndex: 0,
                     charIndex: 0,
                     deleting: false,
                     text: 'Pizza Ovens',
                     timer: null,
                     init() {
                         this.charIndex = this.words[0].length;
                         this.deleting = true;
                         this.timer = setTimeout(() => this.tick(), 1400);
                         this.$nextTick(() => this.updateActive());
                     },
                     tick() {
                         const current = this.words[this.wordIndex];
                         if (!this.deleting) {
                             this.charIndex++;
                             this.text = current.slice(0, this.charIndex);
                             if (this.charIndex >= current.length) {
                                 this.deleting = true;
                                 this.timer = setTimeout(() => this.tick(), 1600);
                                 return;
                             }
                             this.timer = setTimeout(() => this.tick(), 65);
                         } else {
                             this.charIndex--;
                             this.text = current.slice(0, Math.max(0, this.charIndex));
                             if (this.charIndex <= 0) {
                                 this.deleting = false;
                                 this.wordIndex = (this.wordIndex + 1) % this.words.length;
                                 this.timer = setTimeout(() => this.tick(), 260);
                                 return;
                             }
                             this.timer = setTimeout(() => this.tick(), 35);
                         }
                     },
                     active: 1,
                     updateActive() {
                         const el = this.$refs.rail;
                         if (!el || !el.children.length) return;
                         // The card whose centre sits closest to the middle of the rail is the highlighted one.
                         const mid = el.scrollLeft + el.clientWidth / 2;
                         let best = 0, bestDist = Infinity;
                         [...el.children].forEach((c, i) => {
                             const d = Math.abs(c.offsetLeft + c.offsetWidth / 2 - mid);
                             if (d < bestDist) { bestDist = d; best = i; }
                         });
                         this.active = best;
                     },
                     scrollBy(dir) {
                         const el = this.$refs.rail;
                         if (!el) return;
                         const card = el.firstElementChild;
                         const step = card ? card.getBoundingClientRect().width + 16 : 360;
                         el.scrollBy({ left: dir * step, behavior: 'smooth' });
                     }
                 }">
            <div class="text-center max-w-2xl mx-auto">
                <p class="font-display font-extrabold text-3xl sm:text-4xl leading-tight">
                    <span class="why-title text-white">Why Choose</span> <span class="text-brand-500">Us</span>
                </p>
                <h2 class="why-title mt-2 font-display font-bold text-base sm:text-2xl text-white leading-snug sm:whitespace-nowrap">
                    {{-- Phones: the typed word drops to its own line instead of running off-screen --}}
                    <span class="block sm:inline align-baseline">We are professionals in</span>
                    <span class="inline-grid align-baseline text-left text-brand-500">
                        {{-- Invisible copies of every word reserve the width of the longest one, so the fixed text never moves --}}
                        @foreach ($typingWords as $word)
                            <span class="col-start-1 row-start-1 invisible whitespace-pre" aria-hidden="true">{{ $word }}</span>
                        @endforeach
                        <span class="col-start-1 row-start-1 whitespace-pre"><span x-text="text">Pizza Ovens</span><span class="inline-block w-[2px] h-[0.85em] align-[-0.06em] ml-0.5 bg-brand-500 animate-pulse" aria-hidden="true"></span></span>
                    </span>
                </h2>
            </div>

            <div class="mt-4 flex items-center justify-end gap-2">
                <button type="button" @click="scrollBy(-1)"
                        class="why-arrow w-10 h-10 grid place-items-center border border-white/25 text-white transition hover:border-brand-500 hover:bg-brand-600"
                        aria-label="Previous service">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button type="button" @click="scrollBy(1)"
                        class="why-arrow w-10 h-10 grid place-items-center border border-white/25 text-white transition hover:border-brand-500 hover:bg-brand-600"
                        aria-label="Next service">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            {{-- Manual horizontal scroll rail — 3 bigger cards per screen on desktop --}}
            <div x-ref="rail"
                 class="why-rail relative mt-3 flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth pb-1"
                 @scroll.passive="updateActive()" @resize.window="updateActive()"
                 role="region" aria-label="Specialist services">
                @foreach ($whyCards as $i => $card)
                    <a href="{{ route('services') }}"
                       class="keep-dark group relative shrink-0 snap-start w-[82%] sm:w-[calc((100%-1rem)/2)] lg:w-[calc((100%-2rem)/3)] h-[340px] sm:h-[420px] rounded-xl overflow-hidden block bg-ink-900 transition-[box-shadow,border-color] duration-300"
                       :class="active === {{ $i }} ? 'ring-2 ring-brand-500 ring-offset-2 ring-offset-transparent border border-brand-500' : 'border border-black/10'"
                       :aria-current="active === {{ $i }} ? 'true' : null">
                        @if ($card->image_url)
                            <img src="{{ $card->image_url }}" alt="{{ $card->title }}"
                                 class="absolute inset-0 w-full h-full object-cover transition duration-500 group-hover:scale-105"
                                 loading="lazy" decoding="async" />
                        @endif
                        <div class="absolute inset-0 bg-linear-to-t from-black/90 via-black/35 to-black/10"></div>

                        <div class="absolute inset-x-3.5 bottom-3.5 rounded-lg backdrop-blur-md px-4 py-3 flex items-end justify-between gap-3 transition-colors duration-300"
                             :class="active === {{ $i }} ? 'bg-brand-600/90 border border-brand-400' : 'bg-black/50 border border-white/15'">
                            <div class="min-w-0">
                                <p class="font-display font-bold text-lg sm:text-xl leading-tight text-white">{{ $card->title }}</p>
                                <p class="mt-1 text-xs text-white/85 line-clamp-2 leading-relaxed">{{ $card->description }}</p>
                            </div>
                            <span class="w-9 h-9 rounded-full bg-white text-brand-600 grid place-items-center shrink-0 shadow-md transition group-hover:bg-brand-600 group-hover:text-white">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="{{ $card->icon ?: \App\Models\WhyChooseCard::DEFAULT_ICON }}" />
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('contact') }}#quote" class="btn-primary cut-corner-sm px-5 py-2.5 text-xs sm:text-sm font-semibold">
                    Get a Quote →
                </a>
                <a href="tel:+{{ config('site.phone_team_intl') }}" class="why-ghost inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-sm font-semibold border border-white/25 text-white hover:border-brand-400 hover:bg-brand-600 transition">
                    Talk to our team
                </a>
            </div>
        </section>
        @endif

        {{-- Category cards — continuous marquee. Arrows and a drag or swipe move it; it pauses while held. --}}
        <section id="shop" class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 sm:pt-10 scroll-mt-28"
                 x-data="categoryStrip()">
            <div class="flex items-center justify-between gap-4 mb-4">
                <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white leading-none">
                    Shop by category
                </h2>
                <div class="flex items-center gap-2">
                    <button type="button" @click="prev()"
                            class="w-10 h-10 grid place-items-center border border-white/25 text-white transition hover:border-brand-500 hover:bg-brand-600"
                            aria-label="Previous categories">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button type="button" @click="next()"
                            class="w-10 h-10 grid place-items-center border border-white/25 text-white transition hover:border-brand-500 hover:bg-brand-600"
                            aria-label="Next categories">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <div x-ref="wrap" class="cat-marquee" role="region" aria-label="Shop by category"
                 @pointerenter="enter($event)" @pointerleave="leave($event)"
                 @pointerdown="down($event)" @pointermove="move($event)"
                 @pointerup="up()" @pointercancel="up()" @dragstart.prevent>
                <div x-ref="track" class="cat-marquee-track">
                    @foreach ([false, true] as $copy)
                        <div class="cat-marquee-set" @if ($copy) aria-hidden="true" @endif>
                            @foreach ($categories as $category)
                                <a href="{{ route('products') }}#{{ $category->slug }}"
                                   @unless ($copy) role="listitem" @endunless
                                   @if ($copy) tabindex="-1" @endif
                                   class="cat-card tm-promo keep-dark group flex flex-col overflow-hidden text-white">
                                    <div class="relative aspect-[5/4] overflow-hidden bg-ink-900 shrink-0">
                                        @if ($category->image_url)
                                            <img src="{{ $category->image_url }}" alt="{{ $copy ? '' : $category->name }}" class="absolute inset-0 img-cover transition duration-500 group-hover:scale-105" loading="lazy" decoding="async" />
                                        @else
                                            <span class="absolute inset-0 grid place-items-center font-display font-extrabold uppercase text-white/15 text-center px-3 text-lg">{{ $category->name }}</span>
                                        @endif
                                    </div>
                                    <div class="p-3 sm:p-4 min-h-[4.75rem]">
                                        <p class="font-display font-extrabold uppercase text-sm sm:text-base leading-tight text-white line-clamp-2 min-h-[2.5em]">{{ $category->name }}</p>
                                        @if ($category->tagline)
                                            <p class="mt-1 text-xs text-white/85 truncate">{{ $category->tagline }}</p>
                                        @elseif ($category->products_count)
                                            <p class="mt-1 text-xs text-white/85 truncate">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</p>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Product grid with tabs --}}
        <div x-data="orderForm(@js(\App\Models\Product::orderFormReopen($errors)))" @keydown.escape.window="close()">
            <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-10"
                     x-data="productFilter(@js($categories->pluck('slug')), @js($categories->pluck('name', 'slug')))"
                     @keydown.escape.window="open = false">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="min-w-0 flex-1">
                        @include('partials.product-filter')
                    </div>
                    <a href="{{ route('products') }}"
                       class="self-start inline-flex items-center gap-2 btn-primary px-4 py-2.5 font-bold uppercase tracking-wider text-xs shrink-0">
                        See all products <span aria-hidden="true">→</span>
                    </a>
                </div>

                @include('partials.order-placed')

                <div class="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4">
                    @forelse ($shopProducts as $product)
                        @include('partials.product-card', [
                            'product' => $product,
                            'filterable' => true,
                            'showNew' => $loop->iteration <= 2 && ! $product->is_hot,
                            'cardClass' => 'tm-card tm-panel',
                        ])
                    @empty
                        <p class="col-span-full border border-dashed border-white/15 p-12 text-center font-mono uppercase tracking-widest text-steel-400">No products published yet.</p>
                    @endforelse
                </div>

                <div class="mt-8 flex justify-center">
                    <a href="{{ route('products') }}"
                       class="inline-flex items-center gap-2 btn-primary px-6 py-3.5 font-bold uppercase tracking-wider text-sm">
                        See all products <span aria-hidden="true">→</span>
                    </a>
                </div>
            </section>

            @include('partials.order-modal')
        </div>

        {{-- Our services — same mosaic design, driven by published services --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-10 sm:pb-14">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-4">
                <h2 class="font-display font-extrabold uppercase text-xl sm:text-2xl text-white leading-none">Our services</h2>
                <a href="{{ route('services') }}"
                   class="self-start inline-flex items-center gap-2 btn-primary px-4 py-2.5 font-bold uppercase tracking-wider text-xs shrink-0">
                    See all services <span aria-hidden="true">→</span>
                </a>
            </div>

            @if ($featuredService)
                <div class="grid md:grid-cols-12 gap-3 sm:gap-4">
                    <a href="{{ $featuredService->url() }}"
                       class="md:col-span-5 keep-dark relative min-h-[320px] sm:min-h-[420px] overflow-hidden bg-ink-900 group">
                        @if ($featuredService->image_url)
                            <img src="{{ $featuredService->image_url }}" alt="{{ $featuredService->alt ?: $featuredService->title }}" class="absolute inset-0 img-cover opacity-60 group-hover:scale-105 transition duration-500" loading="lazy" decoding="async" />
                        @endif
                        <div class="absolute inset-0 bg-linear-to-t from-ink-950 via-ink-950/40 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                            <p class="font-display font-extrabold uppercase text-2xl sm:text-3xl text-brand-400 leading-tight">{{ $featuredService->title }}</p>
                            <p class="mt-2 text-white font-display font-extrabold uppercase text-xl sm:text-2xl">
                                {{ $featuredService->summary ? \Illuminate\Support\Str::limit($featuredService->summary, 48) : 'Supply + install' }}
                            </p>
                            <span class="mt-4 inline-flex btn-primary px-4 py-2 font-bold uppercase tracking-wider text-xs">Learn more</span>
                        </div>
                    </a>

                    <div class="md:col-span-7 grid sm:grid-cols-2 gap-3 sm:gap-4">
                        @foreach ($sideServices as $service)
                            <a href="{{ $service->url() }}"
                               class="keep-dark relative min-h-[160px] overflow-hidden bg-ink-900 group">
                                @if ($service->image_url)
                                    <img src="{{ $service->image_url }}" alt="{{ $service->alt ?: $service->title }}" class="absolute inset-0 img-cover opacity-50 group-hover:scale-105 transition duration-500" loading="lazy" decoding="async" />
                                @endif
                                <div class="absolute inset-0 bg-ink-950/55"></div>
                                <div class="relative h-full flex flex-col justify-end p-5">
                                    <p class="font-display font-extrabold uppercase text-lg text-brand-400">{{ $service->title }}</p>
                                    <p class="text-white font-bold uppercase text-sm">
                                        {{ $service->summary ? \Illuminate\Support\Str::limit($service->summary, 40) : 'Enquire for a site visit' }}
                                    </p>
                                    <span class="mt-2 text-xs font-bold uppercase tracking-wider text-white underline">Enquire</span>
                                </div>
                            </a>
                        @endforeach

                        <a href="{{ $wa }}" target="_blank" rel="noopener"
                           class="keep-dark relative min-h-[160px] overflow-hidden bg-ink-900 group">
                            <img src="{{ asset('images/cyclone-installation.webp') }}" alt="" class="absolute inset-0 img-cover opacity-45 group-hover:scale-105 transition duration-500" />
                            <div class="absolute inset-0 bg-ink-950/60"></div>
                            <div class="relative h-full flex flex-col justify-end p-5">
                                <p class="font-display font-extrabold uppercase text-lg text-brand-400">100% accountable</p>
                                <p class="text-white font-bold uppercase text-sm">Quote on WhatsApp</p>
                                <span class="mt-2 text-xs font-bold uppercase tracking-wider text-white underline">Chat now</span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="mt-8 flex justify-center">
                    <a href="{{ route('services') }}"
                       class="inline-flex items-center gap-2 btn-primary px-6 py-3.5 font-bold uppercase tracking-wider text-sm">
                        See all services <span aria-hidden="true">→</span>
                    </a>
                </div>
            @else
                <p class="border border-dashed border-white/15 p-12 text-center font-mono uppercase tracking-widest text-steel-400">No services published yet.</p>
            @endif
        </section>

        {{-- Recent projects — newest uploads first; full portfolio on /projects --}}
        @if ($featuredProject)
            <section class="max-w-7xl mx-auto px-4 sm:px-6 pb-10 sm:pb-14">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-4">
                    <div>
                        <p class="font-mono text-[11px] uppercase tracking-[0.22em] text-brand-400">Latest work</p>
                        <h2 class="mt-1 font-display font-extrabold uppercase text-xl sm:text-2xl text-white leading-none">Recent projects</h2>
                    </div>
                    <a href="{{ route('projects') }}"
                       class="self-start inline-flex items-center gap-2 btn-primary px-4 py-2.5 font-bold uppercase tracking-wider text-xs shrink-0">
                        See all projects <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="grid md:grid-cols-12 gap-3 sm:gap-4">
                    <a href="{{ $featuredProject->url() }}"
                       class="md:col-span-6 keep-dark relative min-h-[340px] sm:min-h-[440px] overflow-hidden bg-ink-900 group border border-white/10 hover:border-brand-500 transition">
                        @if ($featuredProject->image_url)
                            <img src="{{ $featuredProject->image_url }}" alt="{{ $featuredProject->alt ?: $featuredProject->title }}" class="absolute inset-0 img-cover group-hover:scale-105 transition duration-700" loading="lazy" decoding="async" />
                        @endif
                        <div class="absolute inset-0 bg-linear-to-t from-ink-950 via-ink-950/50 to-transparent"></div>
                        <span class="absolute top-4 left-4 bg-brand-600 text-white font-mono text-[10px] font-bold uppercase tracking-widest px-2.5 py-1 cut-corner-sm">New</span>
                        <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8">
                            <p class="font-mono text-[11px] uppercase tracking-[0.22em] text-brand-300">{{ $featuredProject->tag }}</p>
                            <p class="mt-2 font-display font-extrabold uppercase text-2xl sm:text-4xl text-white leading-[1.05]">{{ $featuredProject->title }}</p>
                            @if ($featuredProject->text)
                                <p class="mt-3 max-w-md text-sm text-steel-300 leading-relaxed line-clamp-2">{{ $featuredProject->text }}</p>
                            @endif
                            <span class="mt-5 inline-flex items-center gap-2 btn-primary px-4 py-2 font-bold uppercase tracking-wider text-xs">
                                View project <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span>
                            </span>
                        </div>
                    </a>

                    <div class="md:col-span-6 grid grid-cols-2 gap-3 sm:gap-4">
                        @foreach ($sideProjects as $project)
                            <a href="{{ $project->url() }}"
                               class="keep-dark relative min-h-[170px] sm:min-h-[212px] overflow-hidden bg-ink-900 group border border-white/10 hover:border-brand-500 transition">
                                @if ($project->image_url)
                                    <img src="{{ $project->image_url }}" alt="{{ $project->alt ?: $project->title }}" class="absolute inset-0 img-cover group-hover:scale-105 transition duration-700" loading="lazy" decoding="async" />
                                @endif
                                <div class="absolute inset-0 bg-linear-to-t from-ink-950 via-ink-950/55 to-ink-950/10"></div>
                                <div class="relative h-full flex flex-col justify-end p-4 sm:p-5">
                                    <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-brand-300 truncate">{{ $project->tag }}</p>
                                    <p class="mt-1 font-display font-extrabold uppercase text-sm sm:text-lg text-white leading-tight line-clamp-2">{{ $project->title }}</p>
                                    <span class="mt-2 inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-brand-400">
                                        View <span aria-hidden="true" class="transition group-hover:translate-x-1">→</span>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="mt-8 flex justify-center">
                    <a href="{{ route('projects') }}"
                       class="inline-flex items-center gap-2 btn-primary px-6 py-3.5 font-bold uppercase tracking-wider text-sm">
                        See all projects <span aria-hidden="true">→</span>
                    </a>
                </div>
            </section>
        @endif
    </div>

    <x-cta title="Ready to talk materials or installation?">
        <x-cta-button href="{{ route('contact') }}#quote">Request a Quote</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_team_intl') }}" icon="☎" outline>Talk to our team</x-cta-button>
    </x-cta>
</x-layouts.site>
