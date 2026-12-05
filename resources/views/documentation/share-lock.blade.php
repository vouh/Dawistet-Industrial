<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Unlock docs | Dawistet</title>
    @include('partials.theme-init')
    @vite(['resources/css/docs.css'])
    <style>
        .share-lock-overlay {
            position: fixed; inset: 0; z-index: 80;
            background: rgba(4, 6, 9, .78); backdrop-filter: blur(6px);
            display: grid; place-items: center; padding: 1rem;
        }
        .share-lock-modal {
            width: min(420px, 100%);
            background: #0b0f14;
            color: #e8e4df;
            border: 1px solid rgba(255,255,255,.12);
            box-shadow: 0 24px 60px -20px rgba(0,0,0,.55);
        }
        .share-lock-modal .stripe { height: 6px; background: linear-gradient(90deg, #cc4a0b, #ff6a13, #ffb23f); }
        .share-lock-modal .body { padding: 22px; }
        .share-lock-modal .eyebrow {
            font: 600 10px/1 ui-monospace, monospace; letter-spacing: .22em; text-transform: uppercase;
            color: #8a837a; margin: 0 0 8px;
        }
        .share-lock-modal h1 {
            margin: 0; font: 800 1.35rem/1.1 Montserrat, system-ui, sans-serif; text-transform: uppercase; color: #fff;
        }
        .share-lock-modal .help { margin: 10px 0 0; font-size: .9rem; color: #a59d93; line-height: 1.5; }
        .share-lock-modal label { display: block; margin-top: 18px; }
        .share-lock-modal .lbl {
            display: block; font: 600 11px/1 ui-monospace, monospace; letter-spacing: .14em;
            text-transform: uppercase; color: #8a837a; margin-bottom: 6px;
        }
        .share-lock-modal input {
            width: 100%; box-sizing: border-box; min-height: 44px; padding: 10px 12px;
            font: 600 15px/1.2 ui-monospace, Consolas, monospace;
            border: 1px solid rgba(255,255,255,.14); background: #121821; color: #fff;
        }
        .share-lock-modal input:focus { outline: 3px solid rgba(255,106,19,.35); border-color: #ff6a13; }
        .share-lock-modal .err { margin: 8px 0 0; color: #ff8a8a; font-size: .875rem; font-weight: 600; }
        .share-lock-modal .actions { margin-top: 18px; display: grid; gap: 10px; }
        .share-lock-modal button {
            min-height: 44px; border: 0; cursor: pointer;
            background: #cc4a0b; color: #fff; font: 800 .8rem/1 Montserrat, system-ui, sans-serif;
            text-transform: uppercase; letter-spacing: .08em;
        }
        .share-lock-modal button:hover { background: #ff6a13; }
    </style>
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
    </div>

    <div class="share-lock-overlay" role="dialog" aria-modal="true" aria-labelledby="share-lock-title">
        <div class="share-lock-modal">
            <div class="stripe"></div>
            <div class="body">
                <p class="eyebrow">Protected handbook</p>
                <h1 id="share-lock-title">Enter access code</h1>
                <p class="help">
                    {{ $link->label ? "“{$link->label}” needs" : 'This share link needs' }}
                    the access code from your Dawistet contact.
                </p>
                <form method="POST" action="{{ route('docs.share.unlock', $link->token) }}">
                    @csrf
                    <label>
                        <span class="lbl">Access code</span>
                        <input name="code" type="text" inputmode="text" autocomplete="one-time-code" autofocus required
                               value="{{ old('code') }}" aria-invalid="{{ $errors->has('code') ? 'true' : 'false' }}" />
                    </label>
                    @error('code') <p class="err">{{ $message }}</p> @enderror
                    <div class="actions">
                        <button type="submit">Unlock documentation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
