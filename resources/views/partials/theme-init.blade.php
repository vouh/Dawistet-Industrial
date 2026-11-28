{{-- Apply the saved theme before first paint (default: dark). Shared with /admin. --}}
<script>
    (function () {
        let t = null;
        try { t = localStorage.getItem('dawistet_theme'); } catch (e) { /* storage blocked */ }
        const dark = t ? t === 'dark' : true;
        const root = document.documentElement;
        root.classList.toggle('dark', dark);
        root.classList.toggle('light', !dark);
        root.classList.add('js');
    })();
</script>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@600;700;800;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />
