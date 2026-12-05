{{-- Tells the server an admin tab is still open (see EnsureAdminSessionFresh). If the session
     has expired, go to the sign-in page. A page restored from the back/forward cache reloads
     so the server can check it. --}}
<script>
    setInterval(() => {
        fetch(@js(route('admin.ping')), { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
            .then((res) => { if (res.status === 401) location.href = @js(route('admin.login')); })
            .catch(() => {});
    }, 60000);
    addEventListener('pageshow', (e) => { if (e.persisted) location.reload(); });
</script>
