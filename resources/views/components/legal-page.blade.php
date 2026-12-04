{{-- Plain reading layout for the Terms and Privacy pages. The slot holds <h2>/<p>/<ul> content. --}}
@props(['title', 'description', 'updated'])
<x-layouts.site :title="$title.' | Dawistet Industrial'" :description="$description">
    <section class="pt-24 sm:pt-28 pb-16 sm:pb-24">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <h1 class="font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-5xl leading-[1] text-white">{{ $title }}</h1>
            <p class="mt-4 text-sm text-steel-400">Last updated {{ $updated }}</p>

            <div class="legal mt-10 text-steel-300 leading-relaxed">
                {{ $slot }}
            </div>

            <p class="mt-12 pt-6 border-t border-white/10 text-sm text-steel-400">
                Questions? Email <a class="text-brand-400 hover:text-brand-300" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a>
                or call <a class="text-brand-400 hover:text-brand-300" href="tel:+{{ config('site.phone_intl') }}">{{ config('site.phone') }}</a>.
            </p>
        </div>
    </section>
</x-layouts.site>
