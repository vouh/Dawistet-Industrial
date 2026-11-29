{{-- Dawistet logo lockup: the "D" mark plus the three-line name from the logo artwork.
     size: "md" (header, footer) or "sm" (compact). --}}
@props(['size' => 'md', 'href' => null])
@php
    $s = $size === 'sm'
        ? ['img' => 'h-8', 'name' => 'text-[17px]', 'tech' => 'text-[8.5px] mt-[3px]', 'ltd' => 'text-[6px] mt-[3px]']
        : ['img' => 'h-9 sm:h-11', 'name' => 'text-[19px] sm:text-[23px]', 'tech' => 'text-[9px] sm:text-[11px] mt-[3px] sm:mt-1', 'ltd' => 'text-[6.5px] sm:text-[7.5px] mt-[3px] sm:mt-1'];
@endphp
<a href="{{ $href ?? route('home') }}" {{ $attributes->merge(['class' => 'flex items-center gap-2.5 shrink-0']) }} aria-label="Dawistet Technology Industrial Limited — home">
    <img src="{{ asset('images/logo-mark-200.png') }}" alt="" class="{{ $s['img'] }} w-auto" width="200" height="107" />
    <span class="leading-none">
        <span class="wordmark wordmark-name {{ $s['name'] }}">Dawistet</span>
        <span class="wordmark wordmark-tech {{ $s['tech'] }}">Technology</span>
        <span class="wordmark wordmark-ltd {{ $s['ltd'] }}">Industrial Limited</span>
    </span>
</a>
