<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>How to | Dawistet</title>
    @include('partials.theme-init')
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
    <style>
        /* Self-contained lock modal — always visible even if admin.css lags behind deploy */
        .share-lock-overlay {
            position: fixed; inset: 0; z-index: 80;
            background: rgba(4, 6, 9, .72); backdrop-filter: blur(4px);
        }
        .share-lock-modal {
            position: fixed; left: 50%; top: 50%; z-index: 90;
            width: min(420px, calc(100% - 32px));
            transform: translate(-50%, -50%);
            background: var(--panel, #fff);
            color: var(--text, #1f1a17);
            border: 1px solid var(--line, rgba(60,45,35,.14));
            box-shadow: 0 24px 60px -20px rgba(0,0,0,.45);
            display: flex; flex-direction: column; max-height: calc(100dvh - 32px); overflow: auto;
        }
        .share-lock-modal .stripe { height: 6px; background: linear-gradient(90deg, #cc4a0b, #ff6a13, #ffb23f); }
        .share-lock-modal .body { padding: 22px 22px 20px; }
        .share-lock-modal .eyebrow { font: 600 10px/1 ui-monospace, monospace; letter-spacing: .22em; text-transform: uppercase; color: var(--muted, #5f5a55); margin: 0 0 8px; }
        .share-lock-modal h1 { margin: 0; font: 800 1.35rem/1.1 Montserrat, system-ui, sans-serif; text-transform: uppercase; }
        .share-lock-modal .help { margin: 10px 0 0; font-size: .9rem; color: var(--muted, #5f5a55); line-height: 1.5; }
        .share-lock-modal label { display: block; margin-top: 18px; }
        .share-lock-modal .lbl { display: block; font: 600 11px/1 ui-monospace, monospace; letter-spacing: .14em; text-transform: uppercase; color: var(--muted, #5f5a55); margin-bottom: 6px; }
        .share-lock-modal input {
            width: 100%; box-sizing: border-box; min-height: 44px; padding: 10px 12px;
            font: 600 15px/1.2 ui-monospace, Consolas, monospace;
            border: 1px solid var(--line, rgba(60,45,35,.2)); background: var(--panel-2, #f7f3ef); color: inherit;
        }
        .share-lock-modal input:focus { outline: 3px solid rgba(255,106,19,.35); border-color: #ff6a13; }
        .share-lock-modal .err { margin: 8px 0 0; color: #c0392b; font-size: .875rem; font-weight: 600; }
        .share-lock-modal .actions { margin-top: 18px; display: grid; gap: 10px; }
        .share-lock-modal .btn-unlock {
            display: inline-flex; align-items: center; justify-content: center; min-height: 46px;
            padding: 0 18px; border: 0; cursor: pointer; font: 700 13px/1 Inter, system-ui, sans-serif;
            letter-spacing: .06em; text-transform: uppercase; background: #cc4a0b; color: #fff;
        }
        .share-lock-modal .btn-admin {
            display: inline-flex; align-items: center; justify-content: center; min-height: 44px;
            padding: 0 18px; text-decoration: none; font: 700 12px/1 Inter, system-ui, sans-serif;
            letter-spacing: .06em; text-transform: uppercase; border: 1px solid var(--line, rgba(60,45,35,.2));
            color: inherit; background: transparent;
        }
        .share-lock-modal .note { margin: 14px 0 0; font-size: 12px; color: var(--muted, #5f5a55); text-align: center; }
        .share-blank { min-height: 100dvh; background: var(--bg, #fbf8f5); }
    </style>
</head>
<body class="font-sans min-h-screen">
    @include('partials.preloader')

    @if ($unlocked && $dataUrl)
        <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-10">
            @include('partials.docs-viewer', ['dataUrl' => $dataUrl])
        </main>
    @else
        {{-- No page chrome / nav — access is modal-only --}}
        <div class="share-blank" aria-hidden="true"></div>

        <div class="share-lock-overlay" aria-hidden="true"></div>
        <div class="share-lock-modal" role="dialog" aria-modal="true" aria-labelledby="doc-access-title">
            <div class="stripe" aria-hidden="true"></div>
            <div class="body">
                <p class="eyebrow">Shared how-to</p>
                <h1 id="doc-access-title">Enter access code</h1>
                <p class="help">This link is protected. Enter the access code you were given — not the admin sign-in password.</p>

                <form method="POST" action="{{ route('docs.share.unlock', $link->token) }}">
                    @csrf
                    <label>
                        <span class="lbl">Access code</span>
                        <input type="text" name="code" value="{{ old('code') }}" required maxlength="100" autocomplete="off" spellcheck="false" autofocus @error('code') aria-invalid="true" @enderror placeholder="e.g. Docs-4827" />
                    </label>
                    @error('code') <p class="err" role="alert">{{ $message }}</p> @enderror

                    <div class="actions">
                        <button type="submit" class="btn-unlock">Unlock how-to</button>
                        @auth
                            <a class="btn-admin" href="{{ route('admin.docs') }}">Go to admin how-to</a>
                        @else
                            <a class="btn-admin" href="{{ route('admin.login') }}">Go to admin sign in</a>
                        @endauth
                    </div>
                </form>
                <p class="note">Ask the person who shared this link for the code.</p>
            </div>
        </div>
    @endif

    @include('partials.error-modal')
</body>
</html>
