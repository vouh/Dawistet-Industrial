{{-- Apply the saved theme before first paint (default: light, matching the logo). Shared with /admin. --}}
<script>
    (function () {
        let t = null;
        try { t = localStorage.getItem('dawistet_theme'); } catch (e) { /* storage blocked */ }
        const dark = t === 'dark';
        const root = document.documentElement;
        root.classList.toggle('dark', dark);
        root.classList.toggle('light', !dark);
        root.classList.add('js');
    })();
</script>
<meta name="theme-color" content="#a83c0b" />
<link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any" />
<link rel="icon" type="image/png" href="{{ asset('images/favicon-32.png') }}?v=2" sizes="32x32" />
<link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}?v=2" />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />
