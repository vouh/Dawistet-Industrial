// Dawistet Admin — Alpine components
import Alpine from 'alpinejs';
import { isDark, toggleTheme } from './theme';

window.Alpine = Alpine;

Alpine.data('adminShell', (flash = null) => ({
    sidebarOpen: false,
    dark: isDark(),
    toast: { show: false, text: '', kind: 'ok' },
    timer: null,
    init() {
        if (flash) this.notify(flash.text, flash.kind);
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
    // Press "/" anywhere (outside a field) to jump to the search box.
    focusSearch(e) {
        if (e.key !== '/' || e.target.closest('input, textarea, select, [contenteditable]')) return;
        const box = this.$refs.search;
        if (box && box.offsetParent !== null) {
            e.preventDefault();
            box.focus();
        }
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

// Products page: add/edit drawer and delete confirmation.
// `reopen` carries the product id and old input after a failed save, so the drawer comes back with the errors.
Alpine.data('productsPage', ({ storeUrl, defaultCategory, reopen }) => ({
    drawer: false,
    editing: null,       // product being edited, or null when adding
    form: {},
    preview: null,       // image shown in the dropzone
    removeImage: false,
    dragging: false,
    confirm: null,       // product pending deletion
    lastFocus: null,

    init() {
        if (reopen) this.open(reopen.product, reopen.old);
    },

    blank() {
        return { name: '', category: defaultCategory, spec: '', description: '', uses: '', price: '', status: 'published', is_hot: false, image_url: '' };
    },

    open(product = null, old = null) {
        this.lastFocus = document.activeElement;
        this.editing = product;
        const base = product
            ? { ...this.blank(), ...product, price: product.price ?? '', image_url: /^https?:/.test(product.image || '') ? product.image : '' }
            : this.blank();
        this.form = old ? { ...base, ...old, is_hot: !!old.is_hot } : base;
        this.preview = product?.image_url || null;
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

    askDelete(product) {
        this.lastFocus = document.activeElement;
        this.confirm = product;
        this.$nextTick(() => this.$refs.confirmYes?.focus());
    },

    escape() {
        if (this.confirm) { this.confirm = null; this.lastFocus?.focus(); }
        else if (this.drawer) this.close();
    },
}));

// Quote / order editor: line items with live totals. The server recalculates on save.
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

Alpine.start();
