// Dawistet Admin — Alpine components
import Alpine from 'alpinejs';
import { isDark, toggleTheme } from './theme';
import { friendlyFetch, registerErrorModal } from './error-modal';

window.Alpine = Alpine;

Alpine.data('adminShell', (flash = null) => ({
    sidebarOpen: false,
    dark: isDark(),
    toast: { show: false, text: '', kind: 'ok' },
    timer: null,
    init() {
        if (flash) this.notify(flash.text, flash.kind);
        window.addEventListener('admin-toast', (e) => {
            if (e.detail?.text) this.notify(e.detail.text, e.detail.kind || 'ok');
        });
    },
    toggleTheme() {
        this.dark = toggleTheme();
    },
    // Desktop: collapse/expand the side panel (remembered). Phones: open the slide-in menu.
    toggleSidebar() {
        if (!window.matchMedia('(min-width: 1024px)').matches) {
            this.sidebarOpen = true;
            return;
        }
        const collapsed = document.documentElement.classList.toggle('sb-collapsed');
        try { localStorage.setItem('dawistet_sidebar', collapsed ? 'collapsed' : 'open'); } catch (e) { /* storage blocked */ }
    },
    notify(text, kind = 'ok') {
        this.toast = { show: true, text, kind };
        clearTimeout(this.timer);
        this.timer = setTimeout(() => (this.toast.show = false), 3200);
    },
}));

Alpine.data('themeToggle', () => ({
    dark: isDark(),
    toggle() {
        this.dark = toggleTheme();
    },
}));

Alpine.data('pdfDownload', () => ({
    busy: false,
    done: false,
    async download(url, fallbackName = 'order.pdf') {
        if (!url || this.busy) return;
        this.busy = true;
        this.done = false;
        try {
            const res = await fetch(url, { credentials: 'same-origin' });
            if (!res.ok) throw new Error('PDF download failed');
            const blob = await res.blob();
            const cd = res.headers.get('content-disposition') || '';
            const match = cd.match(/filename="?([^"]+)"?/i);
            const filename = match ? match[1] : fallbackName;
            const objectUrl = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = objectUrl;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
            setTimeout(() => URL.revokeObjectURL(objectUrl), 1000);
            this.done = true;
            window.dispatchEvent(new CustomEvent('admin-toast', { detail: { text: `Download successful — ${filename}`, kind: 'ok' } }));
            setTimeout(() => { this.done = false; }, 3000);
        } catch (e) {
            window.dispatchEvent(new CustomEvent('admin-toast', { detail: { text: 'Could not download PDF. Please try again.', kind: 'err' } }));
        } finally {
            this.busy = false;
        }
    },
}));

// Products, Services and Projects pages: add/edit drawer and delete confirmation.
// `emptyForm` is an empty form; its true/false fields are checkboxes.
// `reopen` carries the record and old input after a failed save, so the drawer comes back with the errors.
Alpine.data('catalogPage', ({ storeUrl, blank: emptyForm, reopen, autoOpen = null, autoAdd = false, ids = [], bulkDestroyUrl = null, itemLabel = 'item' }) => ({
    drawer: false,
    editing: null,       // record being edited, or null when adding
    form: { ...emptyForm, image_url: '' },
    preview: null,       // image shown in the dropzone
    removeImage: false,
    dragging: false,
    confirm: null,       // record pending deletion, or { bulk: true }
    selected: [],
    ids,
    bulkDestroyUrl,
    itemLabel,
    lastFocus: null,

    init() {
        // Reopen after a failed save, or open from a search suggestion (?edit=ID / ?add=1).
        if (reopen) this.open(reopen.record, reopen.old);
        else if (autoOpen) this.open(autoOpen);
        else if (autoAdd) this.open();
    },

    get allSelected() {
        return this.ids.length > 0 && this.selected.length === this.ids.length;
    },

    toggleAll() {
        this.selected = this.allSelected ? [] : [...this.ids];
    },

    askBulkDelete() {
        if (! this.selected.length || ! this.bulkDestroyUrl) return;
        this.lastFocus = document.activeElement;
        this.confirm = { bulk: true };
        this.$nextTick(() => this.$refs.confirmYes?.focus());
    },

    open(record = null, old = null) {
        this.lastFocus = document.activeElement;
        this.editing = record;
        // Mutate the same form object so x-model bindings stay connected.
        const next = { ...emptyForm, image_url: '' };
        if (record) {
            for (const key in next) next[key] = record[key] ?? next[key];
            next.image_url = /^https?:/.test(record.image || '') ? record.image : '';
        }
        if (old) {
            // An unticked checkbox is missing from the old input.
            for (const key in next) next[key] = typeof next[key] === 'boolean' ? !!old[key] : (old[key] ?? next[key]);
        }
        Object.keys(this.form).forEach((key) => delete this.form[key]);
        Object.assign(this.form, next);
        this.preview = record?.image_url || null;
        this.removeImage = false;
        this.$refs.file && (this.$refs.file.value = '');
        this.drawer = true;
        this.$nextTick(() => this.$refs.name?.focus());
    },

    close() {
        this.drawer = false;
        this.lastFocus?.focus();
    },

    get action() {
        return this.editing ? this.editing.update_url : storeUrl;
    },

    pickFile(file) {
        if (!file) return;
        if (!file.type.startsWith('image/')) {
            this.$dispatch('notify', { text: 'That file is not an image.', kind: 'error' });
            return;
        }
        // Put the dropped file on the real input so it's submitted with the form.
        const dt = new DataTransfer();
        dt.items.add(file);
        this.$refs.file.files = dt.files;
        this.form.image_url = '';
        this.removeImage = false;
        this.preview = URL.createObjectURL(file);
    },

    useUrl() {
        if (this.form.image_url) {
            this.$refs.file.value = '';
            this.removeImage = false;
            this.preview = this.form.image_url;
        }
    },

    clearImage() {
        this.$refs.file.value = '';
        this.form.image_url = '';
        this.preview = null;
        this.removeImage = true;
    },

    askDelete(record) {
        this.lastFocus = document.activeElement;
        this.confirm = record;
        this.$nextTick(() => this.$refs.confirmYes?.focus());
    },

    escape() {
        if (this.confirm) { this.confirm = null; this.lastFocus?.focus(); }
        else if (this.drawer) this.close();
    },
}));

// Order editor: line items with live totals. The server recalculates on save.
Alpine.data('documentForm', ({ items, products, discount = 0, vat_rate = 0 }) => {
    let seq = 0;
    const row = (item = {}) => ({ key: ++seq, product_id: null, description: '', quantity: 1, unit: '', unit_price: 0, ...item });
    const byName = new Map(products.map(p => [p.name.toLowerCase(), p]));

    return {
        items: items.length ? items.map(row) : [row()],
        discount: Number(discount) || 0,
        vat_rate: Number(vat_rate) || 0,

        add() {
            this.items.push(row());
        },
        remove(i) {
            if (this.items.length > 1) this.items.splice(i, 1);
        },
        // Link the line to a catalogue product when its name matches, and fill the price if it's empty.
        matchProduct(item) {
            const p = byName.get(item.description.trim().toLowerCase());
            item.product_id = p ? p.id : null;
            if (p && p.price && !item.unit_price) item.unit_price = p.price;
        },
        lineTotal(item) {
            return Math.round((Number(item.quantity) || 0) * (Number(item.unit_price) || 0));
        },
        get subtotal() {
            return this.items.reduce((sum, item) => sum + this.lineTotal(item), 0);
        },
        get discountApplied() {
            return Math.min(Math.max(Number(this.discount) || 0, 0), this.subtotal);
        },
        get vat() {
            return Math.round((this.subtotal - this.discountApplied) * (Number(this.vat_rate) || 0) / 100);
        },
        get total() {
            return this.subtotal - this.discountApplied + this.vat;
        },
        money(n) {
            return 'KES ' + Math.round(n).toLocaleString('en-KE');
        },
    };
});

// Top-bar search: live suggestions (pages, products, enquiries, orders) while typing.
// Arrow keys move, Enter opens the highlighted suggestion (or the full results page), Esc closes.
Alpine.data('adminSearch', (suggestUrl) => {
    let controller = null;
    const escapeHtml = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    return {
        q: '',
        groups: [],
        flat: [],
        open: false,
        active: -1,
        loading: false,

        init() {
            this.q = this.$refs.input.value;
        },
        async lookup() {
            const term = this.q.trim();
            if (term.length < 2) {
                this.groups = []; this.flat = []; this.open = false; this.active = -1;
                return;
            }
            this.loading = true;
            this.open = true;
            controller?.abort();
            controller = new AbortController();
            try {
                const res = await friendlyFetch(`${suggestUrl}?q=${encodeURIComponent(term)}`, {
                    headers: { Accept: 'application/json' }, signal: controller.signal,
                });
                if (!res.ok) throw new Error(`Search failed: ${res.status}`);
                const data = await res.json();
                let i = 0;
                this.groups = data.groups.map(g => ({ ...g, items: g.items.map(item => ({ ...item, i: i++ })) }));
                this.flat = this.groups.flatMap(g => g.items);
                this.active = -1;
            } catch (e) {
                if (e.name !== 'AbortError') { this.groups = []; this.flat = []; }
            } finally {
                this.loading = false;
            }
        },
        move(step) {
            if (!this.flat.length) return;
            this.open = true;
            this.active = (this.active + step + this.flat.length) % this.flat.length;
            this.$nextTick(() => document.getElementById(`sugg-${this.active}`)?.scrollIntoView({ block: 'nearest' }));
        },
        choose(e) {
            const item = this.open && this.flat[this.active];
            if (item) {
                e.preventDefault();
                window.location.href = item.url;
            }
            // Otherwise the form submits to the full results page.
        },
        slash(e) {
            if (e.key !== '/' || e.target.closest('input, textarea, select, [contenteditable]')) return;
            if (this.$refs.input.offsetParent === null) return;
            e.preventDefault();
            this.$refs.input.focus();
        },
        // Escape the text, then highlight the typed term.
        mark(text) {
            const safe = escapeHtml(text);
            const term = this.q.trim();
            if (!term) return safe;
            const pattern = escapeHtml(term).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return safe.replace(new RegExp('(' + pattern + ')', 'ig'), '<mark>$1</mark>');
        },
    };
});

/** How-to page: fetch JSON, left topic list + right HTML content. */
Alpine.data('howtoViewer', (dataUrl) => ({
    dataUrl,
    loading: true,
    error: '',
    title: '',
    subtitle: '',
    topics: [],
    activeId: '',
    topicOpen: false,
    async init() {
        try {
            const res = await fetch(this.dataUrl, {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!res.ok) throw new Error('Could not load how-to content.');
            const data = await res.json();
            this.title = data.title || 'How to';
            this.subtitle = data.subtitle || '';
            this.topics = Array.isArray(data.topics) ? data.topics : [];
            const fromHash = (location.hash || '').replace(/^#/, '');
            this.activeId = this.topics.some((t) => t.id === fromHash)
                ? fromHash
                : (this.topics[0]?.id || '');
        } catch (e) {
            this.error = e.message || 'Could not load how-to content.';
        } finally {
            this.loading = false;
        }
    },
    get groups() {
        const map = new Map();
        for (const topic of this.topics) {
            const g = topic.group || 'How to';
            if (!map.has(g)) map.set(g, []);
            map.get(g).push(topic);
        }
        return [...map.entries()];
    },
    get active() {
        return this.topics.find((t) => t.id === this.activeId) || null;
    },
    select(id) {
        this.activeId = id;
        this.topicOpen = false;
        history.replaceState(null, '', '#' + id);
    },
}));

registerErrorModal(Alpine);
Alpine.start();
