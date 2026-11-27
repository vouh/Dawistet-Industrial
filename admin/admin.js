// Shared admin helpers: theme + demo auth.
// DEMO ONLY — any email/password is accepted and the session lives in localStorage.
(function () {
  const THEME_KEY = 'dawistet_theme'; // shared with the public site
  const AUTH_KEY = 'dawistet_admin_session';

  const store = {
    get(k) { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set(k, v) { try { localStorage.setItem(k, v); } catch (e) { /* ignore */ } },
    del(k) { try { localStorage.removeItem(k); } catch (e) { /* ignore */ } }
  };

  // Initial theme class is applied by ../js/tw-config.js in <head>.

  const sun = '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>';
  const moon = '<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>';

  function paintToggles() {
    const isDark = document.documentElement.classList.contains('dark');
    document.querySelectorAll('[data-theme-toggle]').forEach(b => {
      b.innerHTML = isDark ? sun : moon;
      b.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
      b.title = b.getAttribute('aria-label');
    });
  }

  window.Admin = {
    toggleTheme() {
      const isDark = document.documentElement.classList.toggle('dark');
      document.documentElement.classList.toggle('light', !isDark);
      store.set(THEME_KEY, isDark ? 'dark' : 'light');
      paintToggles();
    },
    session() {
      try { return JSON.parse(store.get(AUTH_KEY)); } catch (e) { return null; }
    },
    login(email) { store.set(AUTH_KEY, JSON.stringify({ email, at: Date.now() })); },
    logout() { store.del(AUTH_KEY); location.href = 'index.html'; },
    requireAuth() {
      if (!this.session()) location.replace('index.html');
    }
  };

  document.addEventListener('DOMContentLoaded', () => {
    paintToggles();
    document.querySelectorAll('[data-theme-toggle]').forEach(b => b.addEventListener('click', () => Admin.toggleTheme()));
  });
})();
