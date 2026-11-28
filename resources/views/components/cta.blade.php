{{-- Orange call-to-action band that closes each page. Buttons go in the slot. --}}
@props(['title'])
<section class="relative overflow-hidden bg-molten-500 text-ink-950">
    <div class="absolute inset-0 opacity-15 grid-bg"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 py-24 sm:py-28 grid lg:grid-cols-12 gap-10 items-center">
        <h2 class="reveal lg:col-span-8 font-display font-extrabold uppercase text-5xl sm:text-7xl leading-[.88]">{{ $title }}</h2>
        <div class="reveal lg:col-span-4 flex flex-col gap-4" data-delay="1">
            {{ $slot }}
        </div>
    </div>
</section>
