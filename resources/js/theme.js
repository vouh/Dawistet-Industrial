// One saved light/dark choice shared by the site and /admin. The initial class is set by an
// inline script in each layout's <head> so the page never flashes the wrong theme.
const KEY = 'dawistet_theme';

export function toggleTheme() {
    const root = document.documentElement;
    const dark = !root.classList.contains('dark');
    root.classList.toggle('dark', dark);
    root.classList.toggle('light', !dark);
    try { localStorage.setItem(KEY, dark ? 'dark' : 'light'); } catch (e) { /* storage blocked */ }
    return dark;
}

export function isDark() {
    return document.documentElement.classList.contains('dark');
}
