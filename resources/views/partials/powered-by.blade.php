{{-- "This website is powered by" credit. --}}
@php($credit = config('site.powered_by'))
<p class="{{ $class ?? '' }} font-mono text-[11px] uppercase tracking-[0.2em] leading-relaxed text-center">
    <span class="block opacity-70">This website is powered by</span>
    @if ($credit['url'])
        <a href="{{ $credit['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold hover:underline">{{ $credit['name'] }} <span aria-hidden="true">↗</span></a>
    @else
        <span class="font-semibold">{{ $credit['name'] }}</span>
    @endif
</p>
