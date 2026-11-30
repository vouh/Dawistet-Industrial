{{-- Button for <x-cta> (sits on the orange band): solid white or white outline. --}}
@props(['href', 'icon' => '→', 'outline' => false])
<a href="{{ $href }}" @class([
    'flex justify-between items-center font-bold uppercase tracking-wider px-8 py-5 transition',
    'border-2 border-white/70 hover:bg-white hover:text-brand-800' => $outline,
    'bg-white text-brand-800 hover:bg-brand-50' => ! $outline,
])>{{ $slot }} <span aria-hidden="true" @class(['text-gold-500' => ! $outline])>{{ $icon }}</span></a>
