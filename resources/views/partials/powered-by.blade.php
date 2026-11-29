{{-- "This website is powered by" credit: spaced capitals, glowing name. --}}
@php($credit = config('site.powered_by'))
<p class="{{ $class ?? '' }} font-sans uppercase text-center leading-relaxed">
    <span class="block text-[8px] sm:text-[9px] font-medium tracking-[0.18em] opacity-80">This website is powered by</span>
    @if ($credit['url'])
        <a href="{{ $credit['url'] }}" target="_blank" rel="noopener" class="credit-glow mt-0.5 inline-flex items-center gap-1.5 text-[9px] sm:text-[10px] font-semibold tracking-[0.14em]">{{ $credit['name'] }} <span aria-hidden="true">↗</span></a>
    @else
        <span class="credit-glow mt-1 inline-block text-[9px] sm:text-[10px] font-semibold tracking-[0.14em]">{{ $credit['name'] }}</span>
    @endif
</p>
