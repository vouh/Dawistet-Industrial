{{-- Friendly error page, drawn as a pop-up over a dimmed backdrop.
     Self-contained on purpose: inline styles and no database, session or Vite assets,
     so it still renders when those are what failed. --}}
@php
    $status = $status ?? (isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500);
    $error = \App\Support\FriendlyError::for($status, $reason ?? null);
    $inAdmin = request()->is('admin', 'admin/*');
    $home = $inAdmin ? url('/admin') : url('/');
    $autoRetry = $status === 503 && ($reason ?? null) === null;
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex" />
    @if ($autoRetry)<meta http-equiv="refresh" content="20" />@endif
    <title>{{ $error['title'] }} — Dawistet</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any" />
    <style>
        :root { --brand: #cc4a0b; --brand-hi: #ff6a13; --gold: #ffb23f; --ink: #1f1a17; --muted: #5f5a55; --line: rgba(60,45,35,.14); --card: #fff; --back: #fbf8f5; }
        @media (prefers-color-scheme: dark) { :root { --back: #07090c; } }
        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body { font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: var(--back); color: var(--ink); display: grid; place-items: center; min-height: 100vh; padding: 16px;
               background-image: radial-gradient(60% 50% at 50% 0%, rgba(255,106,19,.16), transparent 70%); }
        .backdrop { position: fixed; inset: 0; background: rgba(7,9,12,.35); backdrop-filter: blur(3px); }
        .modal { position: relative; width: 100%; max-width: 460px; background: var(--card); border-radius: 18px; overflow: hidden;
                 box-shadow: 0 30px 80px -20px rgba(7,9,12,.45), 0 0 0 1px var(--line); animation: pop .25s ease-out; }
        @keyframes pop { from { transform: translateY(8px) scale(.98); opacity: 0; } }
        .stripe { height: 6px; background: repeating-linear-gradient(-45deg, var(--brand) 0 14px, #07090c 14px 28px); }
        .body { padding: 28px 28px 24px; }
        .top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .top img { height: 34px; width: auto; border-radius: 6px; }
        .code { font: 600 11px/1 ui-monospace, "JetBrains Mono", monospace; letter-spacing: .2em; color: var(--muted); text-transform: uppercase; }
        .icon { margin-top: 22px; width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center; background: #fff4ec; color: var(--brand); }
        h1 { margin: 16px 0 0; font: 800 24px/1.2 Montserrat, Inter, system-ui, sans-serif; letter-spacing: -.01em; }
        p.msg { margin: 10px 0 0; color: var(--muted); line-height: 1.55; }
        ul { margin: 16px 0 0; padding: 14px 16px 14px 34px; background: #fbf8f5; border: 1px solid var(--line); border-radius: 12px; color: var(--ink); line-height: 1.5; font-size: 14px; }
        li + li { margin-top: 4px; }
        .actions { margin-top: 22px; display: flex; flex-wrap: wrap; gap: 10px; }
        .btn { flex: 1 1 auto; display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 18px; border-radius: 10px; font: 600 15px/1 Inter, system-ui, sans-serif; text-decoration: none; cursor: pointer; border: 1px solid var(--line); background: #fff; color: var(--ink); }
        .btn:hover { border-color: var(--brand); }
        .btn-primary { background: var(--brand); border-color: var(--brand); color: #fff; box-shadow: inset 0 -3px 0 var(--gold); }
        .btn-primary:hover { background: #a83c0b; }
        .btn:focus-visible { outline: 3px solid rgba(255,106,19,.45); outline-offset: 2px; }
        .help { margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--line); font-size: 13px; color: var(--muted); }
        .help a { color: var(--brand); font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="backdrop" aria-hidden="true"></div>
    <main class="modal" role="alertdialog" aria-modal="true" aria-labelledby="err-title" aria-describedby="err-msg">
        <div class="stripe"></div>
        <div class="body">
            <div class="top">
                <img src="{{ asset('images/logo-emblem-240.webp') }}" alt="Dawistet" width="240" height="109" />
                <span class="code">Error {{ $status }}</span>
            </div>
            <div class="icon" aria-hidden="true">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            </div>
            <h1 id="err-title">{{ $error['title'] }}</h1>
            <p id="err-msg" class="msg">{{ $error['message'] }}</p>
            @if ($error['tips'])
                <ul>
                    @foreach ($error['tips'] as $tip)<li>{{ $tip }}</li>@endforeach
                </ul>
            @endif
            <div class="actions">
                @if ($error['retry'])
                    <a class="btn btn-primary" href="{{ url()->current() }}" onclick="location.reload(); return false;">Try again</a>
                @elseif ($status === 401)
                    <a class="btn btn-primary" href="{{ url('/admin/login') }}">Sign in</a>
                @endif
                <a class="btn" href="{{ $home }}" onclick="if (history.length > 1) { history.back(); return false; }">Go back</a>
                <a class="btn {{ $error['retry'] || $status === 401 ? '' : 'btn-primary' }}" href="{{ $home }}">{{ $inAdmin ? 'Dashboard' : 'Home page' }}</a>
            </div>
            <p class="help">
                Need help now? Call <a href="tel:+{{ config('site.phone_intl') }}">{{ config('site.phone') }}</a>
                or <a href="https://wa.me/{{ config('site.phone_intl') }}" target="_blank" rel="noopener">WhatsApp us</a>.
            </p>
        </div>
    </main>
</body>
</html>
