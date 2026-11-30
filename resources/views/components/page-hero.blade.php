{{-- Full-bleed photo hero used by the inner pages. The slot is the <h1> content. --}}
@props(['image', 'kicker' => null, 'height' => 'min-h-[75svh]', 'glow' => false, 'size' => 'text-[2rem] sm:text-[7.5vw] lg:text-[6rem]'])
<section class="keep-dark relative {{ $height }} flex items-end overflow-hidden cut-bottom bg-ink-900">
    <img src="{{ $image }}" alt="" class="absolute inset-0 img-cover opacity-50" />
    <div class="absolute inset-0 bg-linear-to-t from-ink-950 via-ink-950/70 to-ink-950/30"></div>
    @if ($glow)
        <div class="absolute inset-0 heat-glow"></div>
    @endif
    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 pt-40 pb-28">
        @if ($kicker)
            <p class="reveal font-mono text-xs uppercase tracking-mega text-brand-300 flex items-center gap-3"><span class="w-10 h-0.5 bg-gold-400"></span> {{ $kicker }}</p>
        @endif
        <h1 @class(['reveal font-display font-extrabold uppercase leading-[.95] text-white', $size, 'mt-6' => $kicker]) data-delay="1">{{ $slot }}</h1>
    </div>
</section>
