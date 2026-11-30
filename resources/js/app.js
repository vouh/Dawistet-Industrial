// Dawistet Industrial — public site interactions
import Alpine from 'alpinejs';
import { toggleTheme } from './theme';
import { friendlyFetch, registerErrorModal } from './error-modal';

document.documentElement.classList.add('js');

window.Alpine = Alpine;

Alpine.data('siteHeader', () => ({
    menuOpen: false,
    scrolled: false,
    init() {
        const onScroll = () => (this.scrolled = window.scrollY > 24);
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        this.$watch('menuOpen', open => (document.body.style.overflow = open ? 'hidden' : ''));
    },
    toggleTheme,
}));

// Header search: a blurred overlay with live suggestions (products, services, pages).
Alpine.data('siteSearch', (url) => ({
    open: false,
    q: '',
    results: [],
    active: -1,
    loading: false,
    timer: null,
    request: null,
    show() {
        this.open = true;
        document.body.style.overflow = 'hidden';
        this.$nextTick(() => this.$refs.input.focus());
    },
    close() {
        if (!this.open) return;
        this.open = false;
        document.body.style.overflow = '';
    },
    search() {
        clearTimeout(this.timer);
        const q = this.q.trim();
        if (q.length < 2) {
            this.request?.abort();
            this.results = [];
            this.active = -1;
            this.loading = false;
            return;
        }
        this.timer = setTimeout(async () => {
            this.request?.abort();
            this.request = new AbortController();
            this.loading = true;
            try {
                const res = await friendlyFetch(`${url}?q=${encodeURIComponent(q)}`, { signal: this.request.signal, headers: { Accept: 'application/json' } });
                this.results = res.ok ? (await res.json()).results : [];
                this.active = this.results.length ? 0 : -1;
                this.loading = false;
            } catch (e) {
                if (e.name !== 'AbortError') { this.results = []; this.loading = false; }
            }
        }, 180);
    },
    move(step) {
        if (!this.results.length) return;
        this.active = (this.active + step + this.results.length) % this.results.length;
        this.$nextTick(() => this.$refs.list?.querySelector('[aria-selected="true"]')?.scrollIntoView({ block: 'nearest' }));
    },
    go() {
        const hit = this.results[this.active];
        if (hit) window.location.href = hit.url;
    },
}));

// Product category tabs; the active tab is mirrored in the URL hash (#thermal …).
Alpine.data('productFilter', (categories) => ({
    active: 'all',
    init() {
        const hash = location.hash.slice(1);
        if (categories.includes(hash)) this.active = hash;
    },
    select(cat) {
        this.active = cat;
        history.replaceState(null, '', cat === 'all' ? location.pathname : '#' + cat);
    },
    shows(cat) {
        return this.active === 'all' || this.active === cat;
    },
}));

// Products page "Order" button: a centred order form for the chosen product.
// `reopen` brings the form back (with errors) after a failed submit.
Alpine.data('orderForm', (reopen = null) => ({
    product: null,
    lastFocus: null,
    init() {
        if (reopen) this.open(reopen);
        this.$watch('product', p => (document.body.style.overflow = p ? 'hidden' : ''));
    },
    open(product) {
        this.lastFocus = document.activeElement;
        this.product = product;
        this.$nextTick(() => this.$refs.first?.focus());
    },
    close() {
        if (!this.product) return;
        this.product = null;
        this.lastFocus?.focus();
    },
}));

registerErrorModal(Alpine);
Alpine.start();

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

initReveal();
initCounters();
initImageFallbacks();
