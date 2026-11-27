// Theme: one saved choice shared by the site and /admin. Default is dark.
(function () {
  let t = null;
  try { t = localStorage.getItem('dawistet_theme'); } catch (e) { /* storage blocked */ }
  const dark = t ? t === 'dark' : true;
  document.documentElement.classList.toggle('dark', dark);
  document.documentElement.classList.toggle('light', !dark);
})();

tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        ink: { 950: '#07090c', 900: '#0b0f14', 800: '#121821', 700: '#1a2230', 600: '#27313f' },
        steel: { 400: '#8a96a8', 300: '#aab4c3', 200: '#cfd6e0' },
        molten: { 600: '#e2560c', 500: '#ff6a13', 400: '#ff8a3d', 300: '#ffb07a' },
        brand: { green: '#2f7a3b' }
      },
      fontFamily: {
        display: ['"Barlow Condensed"', 'system-ui', 'sans-serif'],
        sans: ['Barlow', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace']
      },
      letterSpacing: { mega: '0.32em' }
    }
  }
};
