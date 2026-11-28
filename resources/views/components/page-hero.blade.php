{{-- Full-bleed photo hero used by the inner pages. The slot is the <h1> content. --}}
@props(['image', 'kicker', 'height' => 'min-h-[75svh]', 'glow' => false, 'grid' => true, 'size' => 'text-[14vw] sm:text-[10vw] lg:text-[8.5rem]'])
<section class="keep-dark relative {{ $height }} flex items-end overflow-hidden cut-bottom bg-ink-900">
    <img src="{{ $image }}" alt="" class="absolute inset-0 img-cover opacity-50" />
    <div class="absolute inset-0 bg-linear-to-t from-ink-950 via-ink-950/70 to-ink-950/30"></div>
    @if ($glow)
        <div class="absolute inset-0 heat-glow"></div>
    @endif
    @if ($grid)
        <div class="absolute inset-0 grid-bg opacity-50"></div>
    @endif
    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 pt-40 pb-28">
        <p class="reveal font-mono text-xs uppercase tracking-mega text-molten-400 flex items-center gap-3"><span class="w-10 h-px bg-molten-500"></span> {{ $kicker }}</p>
        <h1 class="reveal mt-6 font-display font-extrabold uppercase leading-[.86] {{ $size }} text-white" data-delay="1">{{ $slot }}</h1>
    </div>
</section>
