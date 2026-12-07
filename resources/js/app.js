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

// Home hero: slides + headline letters that enter from left and right.
Alpine.data('heroSlider', (count = 3, titles = []) => ({
    i: 0,
    from: 0,
    dir: 1,
    tick: 0,
    ready: false,
    timer: null,
    titles,
    init() {
        this.$nextTick(() => { this.ready = true; });
        this.start();
    },
    start() {
        clearInterval(this.timer);
        this.timer = setInterval(() => this.next(), 6500);
    },
    go(n) {
        if (n === this.i) return;
        this.from = this.i;
        this.dir = n > this.i ? 1 : -1;
        this.i = n;
        this.tick++;
        this.start();
    },
    next() {
        this.from = this.i;
        this.dir = 1;
        this.i = (this.i + 1) % count;
        this.tick++;
        this.start();
    },
    prev() {
        this.from = this.i;
        this.dir = -1;
        this.i = (this.i - 1 + count) % count;
        this.tick++;
        this.start();
    },
    slideClass(index) {
        if (index === this.i) return 'is-active';
        if (index === this.from) return this.dir === 1 ? 'is-exit-left' : 'is-exit-right';
        return this.dir === 1 ? 'is-wait-right' : 'is-wait-left';
    },
    // Letters alternate: even from the left, odd from the right.
    titleHtml() {
        const parts = this.titles[this.i] || [];
        let html = '';
        let n = 0;
        parts.forEach((part) => {
            if (part.break) html += '<br />';
            const style = part.style === 'brand'
                ? ' text-brand-400'
                : part.style === 'outline'
                    ? ' text-outline'
                    : '';
            // Letters are grouped per word so a line can only wrap between words, never mid-word.
            (part.text || '').split(' ').filter(Boolean).forEach((word) => {
                html += '<span class="hero-word">';
                Array.from(word).forEach((ch) => {
                    const side = n % 2 === 0 ? 'from-left' : 'from-right';
                    const delay = (n * 0.035).toFixed(3);
                    html += `<span class="hero-char ${side}${style}" style="animation-delay:${delay}s">${ch}</span>`;
                    n += 1;
                });
                html += '</span> ';
            });
        });
        return html;
    },
}));

// Home category row: keeps sliding, and arrows or a drag/swipe move it from wherever it is.
Alpine.data('categoryStrip', () => ({
    offset: 0,
    loopWidth: 0,
    paused: false,
    hovering: false,
    dragging: false,
    moved: false,
    startX: 0,
    startOffset: 0,
    nudgeLeft: 0,
    last: 0,
    reduce: false,
    init() {
        this.reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.$nextTick(() => {
            this.measure();
            // Images can change card width after first paint — remeasure once they settle.
            this.$refs.track?.querySelectorAll('img').forEach((img) => {
                if (!img.complete) img.addEventListener('load', () => this.measure(), { once: true });
            });
        });
        window.addEventListener('resize', () => this.measure(), { passive: true });
        this.last = performance.now();
        requestAnimationFrame((t) => this.tick(t));
    },
    measure() {
        const set = this.$refs.track?.querySelector('.cat-marquee-set');
        this.loopWidth = set?.offsetWidth || 0;
    },
    cardStep() {
        const set = this.$refs.track?.querySelector('.cat-marquee-set');
        const card = set?.querySelector('.cat-card');
        if (!set || !card) return 240;
        const styles = getComputedStyle(set);
        const gap = parseFloat(styles.columnGap || styles.gap) || 0;
        return card.offsetWidth + gap;
    },
    tick(now) {
        const dt = Math.min(now - this.last, 50);
        this.last = now;
        if (!this.paused && !this.reduce && !document.hidden && this.loopWidth) {
            this.offset += (this.loopWidth / 28000) * dt;
        }
        if (Math.abs(this.nudgeLeft) > 0.4) {
            const step = this.nudgeLeft * 0.16;
            this.offset += step;
            this.nudgeLeft -= step;
        }
        this.wrap();
        if (this.$refs.track) this.$refs.track.style.transform = `translate3d(${-this.offset}px,0,0)`;
        requestAnimationFrame((t) => this.tick(t));
    },
    wrap() {
        const w = this.loopWidth;
        if (!w) return;
        this.offset = ((this.offset % w) + w) % w;
    },
    prev() { this.nudgeLeft -= this.cardStep(); },
    next() { this.nudgeLeft += this.cardStep(); },
    enter(e) {
        if (e.pointerType !== 'mouse') return;
        this.hovering = true;
        this.paused = true;
    },
    leave(e) {
        if (e.pointerType !== 'mouse') return;
        this.hovering = false;
        if (!this.dragging) this.paused = false;
    },
    down(e) {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        this.dragging = true;
        this.moved = false;
        this.paused = true;
        this.startX = e.clientX;
        this.startOffset = this.offset;
    },
    move(e) {
        if (!this.dragging) return;
        const dx = e.clientX - this.startX;
        if (Math.abs(dx) <= 6) return;
        if (!this.moved) {
            this.moved = true;
            this.$refs.wrap.classList.add('is-dragging');
            this.$refs.wrap.setPointerCapture?.(e.pointerId);
        }
        this.offset = this.startOffset - dx;
        this.wrap();
    },
    up() {
        if (!this.dragging) return;
        this.dragging = false;
        this.$refs.wrap.classList.remove('is-dragging');
        this.paused = this.hovering;
        if (!this.moved) return;
        const block = (event) => {
            event.preventDefault();
            event.stopPropagation();
            this.$refs.wrap.removeEventListener('click', block, true);
        };
        this.$refs.wrap.addEventListener('click', block, true);
    },
}));

// Product category tabs; the active tab is mirrored in the URL hash (#thermal …).
// On phones a Filter button opens a modal instead of wrapping a long tab list.
Alpine.data('productFilter', (categories, labels = {}) => ({
    active: 'all',
    open: false,
    labels: { all: 'All', ...labels },
    init() {
        const hash = location.hash.slice(1);
        if (categories.includes(hash)) this.active = hash;
        this.$watch('open', (v) => { document.body.style.overflow = v ? 'hidden' : ''; });
    },
    select(cat) {
        this.active = cat;
        this.open = false;
        history.replaceState(null, '', cat === 'all' ? location.pathname : '#' + cat);
    },
    shows(cat) {
        return this.active === 'all' || this.active === cat;
    },
    activeLabel() {
        return this.labels[this.active] || this.active;
    },
}));

// Shared order modal state — store keeps open() instant even on heavy product grids
// (nested Alpine scopes + body overflow reflows were making Order feel slow).
Alpine.store('order', {
    product: null,
    lastFocus: null,
    open(product) {
        if (! product) return;
        this.lastFocus = document.activeElement;
        this.product = product;
        document.documentElement.classList.add('order-open');
        // Focus after paint so the dialog appears immediately.
        requestAnimationFrame(() => {
            document.querySelector('#order-modal [name="quantity"]')?.focus();
        });
    },
    close() {
        if (! this.product) return;
        this.product = null;
        document.documentElement.classList.remove('order-open');
        this.lastFocus?.focus?.();
        this.lastFocus = null;
    },
});

// Thin wrapper so existing x-data="orderForm(...)" + Escape / reopen keep working.
Alpine.data('orderForm', (reopen = null) => ({
    get product() {
        return Alpine.store('order').product;
    },
    init() {
        if (reopen) Alpine.store('order').open(reopen);
    },
    open(product) {
        Alpine.store('order').open(product);
    },
    close() {
        Alpine.store('order').close();
    },
}));

// PWA install card (bottom-right). Captures beforeinstallprompt; dismiss snoozes for a few hours.
const PWA_DISMISS_KEY = 'dawistet-pwa-dismiss-until';
const PWA_INSTALLED_KEY = 'dawistet-pwa-installed';
const PWA_SNOOZE_MS = 6 * 60 * 60 * 1000; // 6 hours

Alpine.data('pwaInstall', () => ({
    open: false,
    deferred: null,
    init() {
        if (this.alreadyInstalled()) return;

        window.addEventListener('beforeinstallprompt', (event) => {
            event.preventDefault();
            this.deferred = event;
            if (! this.snoozed()) {
                // Let the page settle before showing the card.
                setTimeout(() => { if (this.deferred && ! this.alreadyInstalled() && ! this.snoozed()) this.open = true; }, 1800);
            }
        });

        window.addEventListener('appinstalled', () => {
            localStorage.setItem(PWA_INSTALLED_KEY, '1');
            this.deferred = null;
            this.open = false;
        });
    },
    alreadyInstalled() {
        if (localStorage.getItem(PWA_INSTALLED_KEY) === '1') return true;
        if (window.matchMedia('(display-mode: standalone)').matches) return true;
        if (navigator.standalone === true) return true;
        return false;
    },
    snoozed() {
        const until = Number(localStorage.getItem(PWA_DISMISS_KEY) || 0);
        return until > Date.now();
    },
    dismiss() {
        localStorage.setItem(PWA_DISMISS_KEY, String(Date.now() + PWA_SNOOZE_MS));
        this.open = false;
    },
    async install() {
        if (! this.deferred) {
            this.dismiss();
            return;
        }
        this.open = false;
        this.deferred.prompt();
        const { outcome } = await this.deferred.userChoice;
        this.deferred = null;
        if (outcome === 'accepted') {
            localStorage.setItem(PWA_INSTALLED_KEY, '1');
            localStorage.removeItem(PWA_DISMISS_KEY);
        } else {
            localStorage.setItem(PWA_DISMISS_KEY, String(Date.now() + PWA_SNOOZE_MS));
        }
    },
}));

registerErrorModal(Alpine);
Alpine.start();

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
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

initReveal();
initCounters();
initImageFallbacks();
