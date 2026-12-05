@props(['title', 'description' => null, 'keywords' => null, 'image' => null, 'type' => 'website', 'schema' => [], 'noindex' => false])
@php($canonical = url()->current())
<!doctype html>
<html lang="en-KE">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title }}</title>
    @if ($description)
        <meta name="description" content="{{ $description }}" />
    @endif
    <meta name="keywords" content="{{ \App\Support\Seo::keywords($keywords) }}" />
    <meta name="robots" content="{{ $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1' }}" />
    <link rel="canonical" href="{{ $canonical }}" />
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}" />
    <meta name="author" content="{{ config('site.company') }}" />
    <meta name="application-name" content="Dawistet Industrial" />
    <meta name="theme-color" content="#cc4a0b" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-title" content="Dawistet" />
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" />
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}" />
    <meta name="geo.region" content="KE-110" />
    <meta name="geo.placename" content="Nairobi, Kenya" />
    <meta name="geo.position" content="-1.3102157;36.8739023" />
    <meta name="ICBM" content="-1.3102157, 36.8739023" />

    {{-- Link previews (WhatsApp, Facebook, LinkedIn, X / Chrome share) --}}
    <meta property="og:type" content="{{ $type }}" />
    <meta property="og:site_name" content="Dawistet Industrial" />
    <meta property="og:locale" content="en_KE" />
    <meta property="og:title" content="{{ $title }}" />
    @if ($description)
        <meta property="og:description" content="{{ $description }}" />
    @endif
    <meta property="og:url" content="{{ $canonical }}" />
    <meta property="og:image" content="{{ \App\Support\Seo::imageUrl($image) }}" />
    <meta property="og:image:alt" content="{{ $title }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $title }}" />
    @if ($description)
        <meta name="twitter:description" content="{{ $description }}" />
    @endif
    <meta name="twitter:image" content="{{ \App\Support\Seo::imageUrl($image) }}" />

    <script type="application/ld+json">{!! \App\Support\Seo::graph($schema) !!}</script>
    @include('partials.theme-init')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans">
    @include('partials.preloader')
    @include('partials.header')

    <main>
        {{ $slot }}
    </main>

    @include('partials.map-section')
    @include('partials.footer')

    <a href="https://wa.me/{{ config('site.phone_intl') }}?text={{ rawurlencode('Hi Dawistet, I would like to enquire about...') }}" target="_blank" rel="noopener"
       aria-label="Chat with us on WhatsApp"
       class="fixed bottom-5 right-5 z-40 w-14 h-14 rounded-full bg-[#25D366] text-white grid place-items-center shadow-[0_10px_40px_-5px_rgba(37,211,102,.6)] hover:scale-110 transition">
        <svg viewBox="0 0 32 32" class="w-7 h-7" fill="currentColor" aria-hidden="true"><path d="M16 3C9 3 3.3 8.6 3.3 15.6c0 2.2.6 4.4 1.7 6.3L3 29l7.3-1.9c1.8 1 3.8 1.5 5.8 1.5 7 0 12.7-5.7 12.7-12.6C28.8 8.6 23 3 16 3zm0 23.1c-1.9 0-3.8-.5-5.4-1.5l-.4-.2-4.3 1.1 1.2-4.2-.3-.4a10.4 10.4 0 01-1.6-5.6C5.2 9.8 10 5.1 16 5.1s10.7 4.7 10.7 10.5S21.9 26.1 16 26.1zm5.9-7.8c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.6 8.6 0 01-4.3-3.7c-.3-.6.3-.5 1-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4s-1.2 1.1-1.2 2.7 1.2 3.1 1.3 3.3c.2.2 2.3 3.5 5.6 4.9 2.1.9 2.9 1 4 .8.6-.1 1.9-.8 2.2-1.5s.3-1.4.2-1.5c-.1-.2-.3-.3-.6-.4z"/></svg>
    </a>
    @include('partials.pwa-install')
    @include('partials.error-modal')
</body>
</html>
