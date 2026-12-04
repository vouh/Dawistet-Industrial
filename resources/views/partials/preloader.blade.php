{{-- Shows only when the connection looks slow and the page is still loading after a short grace period.
     Inline CSS/JS so it can appear before Vite finishes. Safe to include on public + admin shells. --}}
<div id="site-preloader" class="site-preloader" aria-hidden="true" role="status">
    <div class="site-preloader__panel">
        <div class="site-preloader__rings" aria-hidden="true">
            <span class="site-preloader__ring site-preloader__ring--a"></span>
            <span class="site-preloader__ring site-preloader__ring--b"></span>
            <span class="site-preloader__ring site-preloader__ring--c"></span>
            <span class="site-preloader__core">
                <svg viewBox="0 0 48 48" width="28" height="28" fill="none" aria-hidden="true">
                    <circle cx="24" cy="24" r="7" stroke="currentColor" stroke-width="2.5"/>
                    <path stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                          d="M24 4v6M24 38v6M4 24h6M38 24h6M10.2 10.2l4.2 4.2M33.6 33.6l4.2 4.2M10.2 37.8l4.2-4.2M33.6 14.4l4.2-4.2"/>
                </svg>
            </span>
        </div>
        <p class="site-preloader__brand">Dawistet</p>
        <p class="site-preloader__label">Loading<span class="site-preloader__dots"></span></p>
        <div class="site-preloader__bar" aria-hidden="true"><span></span></div>
    </div>
</div>

<style>
    .site-preloader {
        position: fixed; inset: 0; z-index: 99999;
        display: grid; place-items: center;
        background:
            radial-gradient(55% 45% at 50% 20%, rgba(255, 106, 19, 0.18), transparent 70%),
            #07090c;
        color: #fff;
        opacity: 0; visibility: hidden; pointer-events: none;
        transition: opacity .35s ease, visibility .35s ease;
    }
    .site-preloader.is-visible {
        opacity: 1; visibility: visible; pointer-events: auto;
    }
    .site-preloader.is-leaving {
        opacity: 0; visibility: hidden; pointer-events: none;
    }
    .site-preloader__panel {
        display: flex; flex-direction: column; align-items: center;
        gap: 14px; padding: 28px 24px; text-align: center;
        width: min(100% - 32px, 280px);
        border: 1px solid rgba(255,255,255,.1);
        background: rgba(15, 18, 24, .92);
        clip-path: polygon(0 0, calc(100% - 18px) 0, 100% 18px, 100% 100%, 0 100%);
        box-shadow: 0 24px 60px -20px rgba(0,0,0,.55);
    }
    .site-preloader__rings {
        position: relative; width: 84px; height: 84px;
        display: grid; place-items: center;
    }
    .site-preloader__ring {
        position: absolute; inset: 0; border-radius: 50%;
        border: 1.5px solid transparent;
    }
    .site-preloader__ring--a {
        border-top-color: #ff6a13;
        border-right-color: rgba(255,106,19,.35);
        animation: preloader-spin 1.1s linear infinite;
    }
    .site-preloader__ring--b {
        inset: 8px;
        border-bottom-color: #ffb23f;
        border-left-color: rgba(255,178,63,.3);
        animation: preloader-spin 1.7s linear infinite reverse;
    }
    .site-preloader__ring--c {
        inset: 16px;
        border: 1px dashed rgba(255,255,255,.18);
        animation: preloader-spin 6s linear infinite;
    }
    .site-preloader__core {
        width: 42px; height: 42px; border-radius: 50%;
        display: grid; place-items: center;
        background: rgba(255,106,19,.12);
        color: #ff6a13;
        animation: preloader-pulse 1.4s ease-in-out infinite;
    }
    .site-preloader__brand {
        margin: 2px 0 0;
        font: 800 1.35rem/1 Montserrat, Inter, system-ui, sans-serif;
        letter-spacing: .04em; text-transform: uppercase;
    }
    .site-preloader__label {
        margin: 0;
        font: 600 .68rem/1 ui-monospace, "JetBrains Mono", Consolas, monospace;
        letter-spacing: .28em; text-transform: uppercase; color: rgba(255,255,255,.55);
    }
    .site-preloader__dots::after {
        content: '';
        animation: preloader-dots 1.2s steps(4, end) infinite;
    }
    .site-preloader__bar {
        width: 100%; height: 3px; margin-top: 4px;
        background: rgba(255,255,255,.08); overflow: hidden;
    }
    .site-preloader__bar span {
        display: block; height: 100%; width: 40%;
        background: linear-gradient(90deg, #cc4a0b, #ff6a13, #ffb23f);
        animation: preloader-bar 1.15s ease-in-out infinite;
    }
    @keyframes preloader-spin { to { transform: rotate(360deg); } }
    @keyframes preloader-pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(.92); opacity: .75; }
    }
    @keyframes preloader-bar {
        0% { transform: translateX(-120%); }
        100% { transform: translateX(280%); }
    }
    @keyframes preloader-dots {
        0% { content: ''; }
        25% { content: '.'; }
        50% { content: '..'; }
        75% { content: '...'; }
    }
    @media (prefers-reduced-motion: reduce) {
        .site-preloader__ring--a,
        .site-preloader__ring--b,
        .site-preloader__ring--c,
        .site-preloader__core,
        .site-preloader__bar span,
        .site-preloader__dots::after { animation: none; }
        .site-preloader__bar span { width: 100%; transform: none; }
        .site-preloader__dots::after { content: '...'; }
    }
</style>

<script>
(function () {
    var el = document.getElementById('site-preloader');
    if (!el) return;

    var conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    var hasConn = !!conn;
    var type = hasConn ? String(conn.effectiveType || '').toLowerCase() : '';
    var slowNet = hasConn && !!(conn.saveData
        || type === 'slow-2g' || type === '2g' || type === '3g'
        || (typeof conn.rtt === 'number' && conn.rtt >= 450)
        || (typeof conn.downlink === 'number' && conn.downlink > 0 && conn.downlink <= 1.2));
    var clearlyFast = hasConn && !slowNet && (
        type === '4g'
        || (typeof conn.downlink === 'number' && conn.downlink >= 5)
        || (typeof conn.rtt === 'number' && conn.rtt > 0 && conn.rtt < 150)
    );

    // Never interrupt fast connections. Without Network Information API, only show if load is clearly stalled.
    if (clearlyFast || document.readyState === 'complete') {
        el.remove();
        return;
    }

    var delay = slowNet ? 200 : 900;
    var shown = false;
    var done = false;
    var showTimer = null;
    var maxTimer = null;

    function show() {
        if (done || shown) return;
        shown = true;
        el.classList.add('is-visible');
        el.setAttribute('aria-hidden', 'false');
        document.documentElement.classList.add('site-preloading');
    }

    function hide() {
        if (done) return;
        done = true;
        if (showTimer) clearTimeout(showTimer);
        if (maxTimer) clearTimeout(maxTimer);
        document.documentElement.classList.remove('site-preloading');
        if (!shown) {
            el.remove();
            return;
        }
        el.classList.add('is-leaving');
        el.setAttribute('aria-hidden', 'true');
        setTimeout(function () { el.remove(); }, 380);
    }

    showTimer = setTimeout(show, delay);
    maxTimer = setTimeout(hide, 12000);

    window.addEventListener('load', hide, { once: true });
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) hide();
    });
})();
</script>
<style>
    html.site-preloading, html.site-preloading body { overflow: hidden; }
</style>
