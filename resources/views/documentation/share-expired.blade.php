<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Link expired | Dawistet Docs</title>
    @include('partials.theme-init')
    @vite(['resources/css/docs.css'])
</head>
<body class="docs-body">
    <div class="docs-app">
        <header class="docs-top">
            <div class="docs-top-inner">
                <span class="docs-brand">
                    <img src="{{ asset('images/logo-emblem-240.webp') }}" alt="" class="docs-brand-mark" width="32" height="32" />
                    <span class="docs-brand-text"><span>Dawistet</span> Docs</span>
                </span>
            </div>
        </header>
        <main class="docs-main" style="max-width:40rem;margin:0 auto">
            <p class="docs-crumb">Share link</p>
            <h1 class="docs-title">This link has expired</h1>
            <p class="docs-lead">
                {{ $link->label ? "“{$link->label}”" : 'This documentation share link' }}
                is no longer valid. Ask Dawistet for a new link and access code.
            </p>
        </main>
    </div>
</body>
</html>
