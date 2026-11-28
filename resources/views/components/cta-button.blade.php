{{-- Button for <x-cta>: solid (dark fill) or outline. --}}
@props(['href', 'icon' => '→', 'outline' => false])
<a href="{{ $href }}" @class([
    'flex justify-between items-center font-bold uppercase tracking-wider px-8 py-5 transition',
    'border-2 border-ink-950 hover:bg-ink-950 hover:text-white' => $outline,
    'bg-ink-950 text-white hover:bg-ink-800' => ! $outline,
])>{{ $slot }} <span aria-hidden="true">{{ $icon }}</span></a>
