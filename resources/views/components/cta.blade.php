{{-- Orange call-to-action band that closes each page. Buttons go in the slot. --}}
@props(['title'])
<section class="keep-dark band-brand relative overflow-hidden text-white">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 py-24 sm:py-28 grid lg:grid-cols-12 gap-10 items-center">
        <h2 class="reveal lg:col-span-8 font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-6xl leading-[.95]">{{ $title }}</h2>
        <div class="reveal lg:col-span-4 flex flex-col gap-4" data-delay="1">
            {{ $slot }}
        </div>
    </div>
</section>
