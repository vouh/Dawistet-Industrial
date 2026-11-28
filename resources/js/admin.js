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

Alpine.start();
