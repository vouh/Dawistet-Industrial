// Dawistet Industrial — shared layout + interactions
const SITE = {
  phone: '0755 522 218',
  phoneIntl: '254755522218',
  email: 'dawitettechnologyindustrial@gmail.com',
  location: 'Nairobi, Kenya'
};

const NAV = [
  { href: 'index.html', label: 'Home' },
  { href: 'about.html', label: 'About' },
  { href: 'products.html', label: 'Products' },
  { href: 'services.html', label: 'Services' },
  { href: 'projects.html', label: 'Projects' },
  { href: 'contact.html', label: 'Contact' }
];

const current = (location.pathname.split('/').pop() || 'index.html').toLowerCase();

const THEME_ICONS = `
  <svg class="i-sun w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
  <svg class="i-moon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>`;

function toggleTheme() {
  const root = document.documentElement;
  const dark = !root.classList.contains('dark');
  root.classList.toggle('dark', dark);
  root.classList.toggle('light', !dark);
  try { localStorage.setItem('dawistet_theme', dark ? 'dark' : 'light'); } catch (e) { /* storage blocked */ }
}

const logo = `
  <a href="index.html" class="flex items-center gap-3 group" aria-label="Dawistet Industrial home">
    <span class="relative grid place-items-center w-11 h-11 bg-molten-500 text-ink-950 cut-corner-sm">
      <svg viewBox="0 0 24 24" class="w-6 h-6" fill="currentColor" aria-hidden="true">
        <path d="M12 2l1.6 2.3 2.7-.6.4 2.8 2.6 1-.9 2.6 1.9 2-1.9 2 .9 2.6-2.6 1-.4 2.8-2.7-.6L12 22l-1.6-2.3-2.7.6-.4-2.8-2.6-1 .9-2.6L3.7 12l1.9-2-.9-2.6 2.6-1 .4-2.8 2.7.6z" opacity=".25"/>
        <path d="M7 16V8h3.2c2.6 0 4.3 1.6 4.3 4s-1.7 4-4.3 4zm2-1.8h1.1c1.4 0 2.3-.9 2.3-2.2s-.9-2.2-2.3-2.2H9z"/>
      </svg>
    </span>
    <span class="leading-none">
      <span class="block font-display font-extrabold text-2xl tracking-wide text-white uppercase">Dawistet</span>
      <span class="block font-mono text-[10px] tracking-mega text-steel-400 uppercase mt-1">Industrial Co.</span>
    </span>
  </a>`;

function renderHeader() {
  const el = document.getElementById('site-header');
  if (!el) return;
  const links = NAV.map(n => `
    <a href="${n.href}" class="nav-link text-sm font-semibold uppercase tracking-widest text-steel-300 hover:text-white transition ${current === n.href ? 'active' : ''}">${n.label}</a>`).join('');
  const mLinks = NAV.map((n, i) => `
    <a href="${n.href}" class="flex items-baseline gap-4 py-3 border-b border-white/10 group">
      <span class="font-mono text-xs text-molten-500">0${i + 1}</span>
      <span class="font-display text-5xl font-extrabold uppercase ${current === n.href ? 'text-molten-500' : 'text-white'} group-hover:text-molten-500 transition">${n.label}</span>
    </a>`).join('');

  el.className = 'fixed top-0 inset-x-0 z-50 border-b border-transparent transition-all duration-300';
  el.innerHTML = `
    <div class="hidden md:block border-b border-white/5 bg-ink-950/60">
      <div class="max-w-7xl mx-auto px-6 h-9 flex items-center justify-between font-mono text-[11px] uppercase tracking-widest text-steel-400">
        <span>Thermal · Refractory · Acoustic · Installation</span>
        <span class="flex gap-6">
          <a href="tel:+${SITE.phoneIntl}" class="hover:text-molten-400">☎ ${SITE.phone}</a>
          <a href="mailto:${SITE.email}" class="hover:text-molten-400">✉ ${SITE.email}</a>
        </span>
      </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-6">
      ${logo}
      <nav class="hidden lg:flex items-center gap-8" aria-label="Primary">${links}</nav>
      <div class="flex items-center gap-3">
        <button type="button" data-theme-toggle class="theme-btn w-11 h-11 grid place-items-center border border-white/15 text-white hover:border-molten-500 transition" aria-label="Toggle light / dark theme" title="Toggle light / dark theme">${THEME_ICONS}</button>
        <a href="contact.html#quote" class="btn-molten hidden sm:inline-flex items-center gap-2 bg-molten-500 text-ink-950 font-bold uppercase tracking-wider text-sm px-5 py-3 cut-corner-sm transition-colors">
          Request Quote <span aria-hidden="true">→</span>
        </a>
        <button id="menu-btn" class="lg:hidden w-11 h-11 grid place-items-center border border-white/15 text-white" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M10 17h10"/></svg>
        </button>
      </div>
    </div>`;

  document.body.insertAdjacentHTML('beforeend', `<div id="mobile-menu" data-open="false" class="lg:hidden fixed inset-0 bg-ink-950 grid-bg z-50 flex flex-col">
      <div class="px-4 sm:px-6 h-20 flex items-center justify-between border-b border-white/10">
        ${logo}
        <button id="menu-close" class="w-11 h-11 grid place-items-center border border-white/15 text-white" aria-label="Close menu">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
      </div>
      <nav class="px-6 pt-6 flex-1 overflow-y-auto" aria-label="Mobile">${mLinks}</nav>
      <div class="p-6 border-t border-white/10">
        <a href="contact.html#quote" class="block text-center bg-molten-500 text-ink-950 font-bold uppercase tracking-wider py-4">Request a Quote</a>
      </div>
    </div>`);

  document.querySelectorAll('[data-theme-toggle]').forEach(b => b.addEventListener('click', toggleTheme));

  const menu = document.getElementById('mobile-menu');
  const btn = document.getElementById('menu-btn');
  const setMenu = open => {
    menu.dataset.open = open;
    btn.setAttribute('aria-expanded', open);
    document.body.style.overflow = open ? 'hidden' : '';
  };
  btn.addEventListener('click', () => setMenu(true));
  document.getElementById('menu-close').addEventListener('click', () => setMenu(false));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') setMenu(false); });

  const onScroll = () => el.classList.toggle('scrolled', window.scrollY > 24);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
}

function renderFooter() {
  const el = document.getElementById('site-footer');
  if (!el) return;
  el.className = 'relative bg-ink-950 border-t border-white/10 overflow-hidden';
  el.innerHTML = `
    <div class="hazard h-2"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-20 pb-10">
      <div class="grid lg:grid-cols-12 gap-12">
        <div class="lg:col-span-5">
          ${logo}
          <p class="mt-6 text-steel-400 max-w-sm leading-relaxed">Thermal, refractory, acoustic and specialist insulation materials — supplied and installed by one accountable team, from enquiry to completion.</p>
          <a href="https://wa.me/${SITE.phoneIntl}" target="_blank" rel="noopener" class="mt-8 inline-flex items-center gap-3 border border-molten-500 text-molten-400 hover:bg-molten-500 hover:text-ink-950 transition px-5 py-3 font-bold uppercase tracking-wider text-sm">
            Chat on WhatsApp <span aria-hidden="true">→</span>
          </a>
        </div>
        <div class="lg:col-span-2">
          <h3 class="font-mono text-xs uppercase tracking-mega text-molten-500 mb-5">Services</h3>
          <ul class="space-y-3 text-steel-300">
            <li><a class="hover:text-white" href="services.html#cyclones">Cyclone Installation</a></li>
            <li><a class="hover:text-white" href="services.html#cladding">Industrial Cladding</a></li>
            <li><a class="hover:text-white" href="services.html#ovens">Ovens &amp; Fireplaces</a></li>
            <li><a class="hover:text-white" href="services.html#boilers">Boilers</a></li>
            <li><a class="hover:text-white" href="services.html#incinerators">Incinerators</a></li>
            <li><a class="hover:text-white" href="services.html#roofing">Roofing</a></li>
          </ul>
        </div>
        <div class="lg:col-span-2">
          <h3 class="font-mono text-xs uppercase tracking-mega text-molten-500 mb-5">Products</h3>
          <ul class="space-y-3 text-steel-300">
            <li><a class="hover:text-white" href="products.html#thermal">Thermal Insulation</a></li>
            <li><a class="hover:text-white" href="products.html#refractory">Refractory Materials</a></li>
            <li><a class="hover:text-white" href="products.html#acoustic">Acoustic Insulation</a></li>
            <li><a class="hover:text-white" href="products.html#accessories">Accessories</a></li>
          </ul>
        </div>
        <div class="lg:col-span-3">
          <h3 class="font-mono text-xs uppercase tracking-mega text-molten-500 mb-5">Contact</h3>
          <ul class="space-y-3 text-steel-300 break-words">
            <li><a class="hover:text-white text-2xl font-display font-bold text-white" href="tel:+${SITE.phoneIntl}">${SITE.phone}</a></li>
            <li><a class="hover:text-white" href="mailto:${SITE.email}">${SITE.email}</a></li>
            <li>${SITE.location}</li>
          </ul>
        </div>
      </div>
      <div class="mt-20 font-display font-extrabold uppercase leading-none text-[18vw] lg:text-[13rem] text-outline select-none" aria-hidden="true">Dawistet</div>
      <div class="mt-6 pt-6 border-t border-white/10 flex flex-col sm:flex-row gap-3 justify-between font-mono text-xs uppercase tracking-widest text-steel-400">
        <span>© <span data-year></span> Dawistet Technology Industrial Company</span>
        <span>Quality solutions · Built to take the heat</span>
      </div>
    </div>`;
}

function renderWhatsApp() {
  const a = document.createElement('a');
  a.href = `https://wa.me/${SITE.phoneIntl}?text=${encodeURIComponent('Hi Dawistet, I would like to enquire about...')}`;
  a.target = '_blank';
  a.rel = 'noopener';
  a.setAttribute('aria-label', 'Chat with us on WhatsApp');
  a.className = 'fixed bottom-5 right-5 z-40 w-14 h-14 rounded-full bg-[#25D366] text-white grid place-items-center shadow-[0_10px_40px_-5px_rgba(37,211,102,.6)] hover:scale-110 transition';
  a.innerHTML = '<svg viewBox="0 0 32 32" class="w-7 h-7" fill="currentColor" aria-hidden="true"><path d="M16 3C9 3 3.3 8.6 3.3 15.6c0 2.2.6 4.4 1.7 6.3L3 29l7.3-1.9c1.8 1 3.8 1.5 5.8 1.5 7 0 12.7-5.7 12.7-12.6C28.8 8.6 23 3 16 3zm0 23.1c-1.9 0-3.8-.5-5.4-1.5l-.4-.2-4.3 1.1 1.2-4.2-.3-.4a10.4 10.4 0 01-1.6-5.6C5.2 9.8 10 5.1 16 5.1s10.7 4.7 10.7 10.5S21.9 26.1 16 26.1zm5.9-7.8c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.6 8.6 0 01-4.3-3.7c-.3-.6.3-.5 1-1.7.1-.2 0-.4 0-.5l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4s-1.2 1.1-1.2 2.7 1.2 3.1 1.3 3.3c.2.2 2.3 3.5 5.6 4.9 2.1.9 2.9 1 4 .8.6-.1 1.9-.8 2.2-1.5s.3-1.4.2-1.5c-.1-.2-.3-.3-.6-.4z"/></svg>';
  document.body.appendChild(a);
}

function initReveal() {
  const els = document.querySelectorAll('.reveal');
  if (!('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('in')); return; }
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  els.forEach(e => io.observe(e));
}

function initCounters() {
  const els = document.querySelectorAll('[data-count]');
  const run = el => {
    const target = +el.dataset.count;
    const suffix = el.dataset.suffix || '';
    const start = performance.now();
    const dur = 1400;
    const tick = now => {
      const p = Math.min((now - start) / dur, 1);
      el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))) + suffix;
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { run(e.target); io.unobserve(e.target); } });
  }, { threshold: 0.5 });
  els.forEach(e => io.observe(e));
}

function initImageFallbacks() {
  const fail = img => {
    img.style.visibility = 'hidden';
    img.parentElement && img.parentElement.classList.add('img-fallback');
  };
  document.querySelectorAll('img').forEach(img => {
    if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) fail(img);
    else img.addEventListener('error', () => fail(img), { once: true });
  });
}

function initProductTabs() {
  const tabs = document.querySelectorAll('.tab-btn');
  if (!tabs.length) return;
  let active = 'all';
  const select = cat => {
    active = cat;
    tabs.forEach(t => t.setAttribute('aria-selected', t.dataset.filter === cat));
    document.querySelectorAll('[data-cat]').forEach(c => { c.hidden = cat !== 'all' && c.dataset.cat !== cat; });
  };
  window.applyProductFilter = () => select(active);
  tabs.forEach(t => t.addEventListener('click', () => {
    select(t.dataset.filter);
    history.replaceState(null, '', t.dataset.filter === 'all' ? location.pathname : '#' + t.dataset.filter);
  }));
  const hash = location.hash.slice(1);
  select([...tabs].some(t => t.dataset.filter === hash) ? hash : 'all');
}

function initQuoteForm() {
  const form = document.getElementById('quote-form');
  if (!form) return;
  const product = new URLSearchParams(location.search).get('product');
  if (product) form.message.value = `I'd like a quote for: ${product}\n\nQuantity / size: `;
  form.addEventListener('submit', e => {
    e.preventDefault();
    if (!form.reportValidity()) return;
    const d = Object.fromEntries(new FormData(form));
    const msg = [
      'NEW QUOTE REQUEST — dawistetindustrial.com',
      `Name: ${d.name}`,
      d.company && `Company: ${d.company}`,
      `Phone: ${d.phone}`,
      d.email && `Email: ${d.email}`,
      `Interested in: ${d.interest}`,
      `Details: ${d.message}`
    ].filter(Boolean).join('\n');
    // Also log it for the admin Enquiries inbox (demo: same browser only)
    window.Records && Records.add('enquiries', { ...d, status: 'new' });
    window.open(`https://wa.me/${SITE.phoneIntl}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
    document.getElementById('form-status').textContent = 'WhatsApp opened with your request — hit send and our team will respond shortly.';
  });
}

document.addEventListener('DOMContentLoaded', () => {
  renderHeader();
  renderFooter();
  renderWhatsApp();
  document.querySelectorAll('[data-year]').forEach(e => (e.textContent = new Date().getFullYear()));
  initReveal();
  initCounters();
  initImageFallbacks();
  initProductTabs();
  initQuoteForm();
});
