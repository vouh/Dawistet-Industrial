{{-- Compact full-bleed photo hero for inner pages. Slot is the <h1> content. --}}
@props([
    'image',
    'kicker' => null,
    'height' => 'min-h-[42svh] sm:min-h-[48svh]',
    'glow' => false,
    'size' => 'text-[1.75rem] sm:text-5xl lg:text-6xl',
    'center' => false,
])
<section class="keep-dark relative {{ $height }} flex {{ $center ? 'items-center' : 'items-end' }} overflow-hidden bg-ink-900">
    <img src="{{ $image }}" alt="" class="absolute inset-0 img-cover opacity-50" />
    <div class="absolute inset-0 bg-linear-to-t from-ink-950 via-ink-950/70 to-ink-950/30"></div>
    @if ($glow)
        <div class="absolute inset-0 heat-glow opacity-40"></div>
    @endif
    <div @class([
        'relative w-full max-w-7xl mx-auto px-4 sm:px-6 pt-24 sm:pt-28 pb-12 sm:pb-16',
        'text-center' => $center,
    ])>
        @if ($kicker)
            <p @class([
                'font-mono text-xs uppercase tracking-[0.22em] text-brand-300 flex items-center gap-3',
                'justify-center' => $center,
            ])>
                @unless ($center)<span class="w-8 h-0.5 bg-gold-400"></span>@endunless
                {{ $kicker }}
            </p>
        @endif
        <h1 @class(['font-display font-extrabold uppercase leading-[1.05] text-white', $size, 'mt-4' => $kicker])>{{ $slot }}</h1>
    </div>
</section>
