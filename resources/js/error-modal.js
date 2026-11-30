// Friendly pop-up for problems that aren't form mistakes: lost internet, server errors,
// expired pages. Form validation stays next to the fields; this never opens for a 422.

const messages = {
    offline: {
        title: "You're offline",
        message: "Your device isn't connected to the internet right now.",
        tips: ['Check your Wi-Fi or mobile data.', 'This message closes by itself when you’re back online.'],
        retry: false,
    },
    network: {
        title: "We couldn't reach the server",
        message: 'Your connection may be slow or interrupted.',
        tips: ['Check your internet connection, then press Try again.'],
        retry: true,
    },
    server: {
        title: 'Something went wrong on our side',
        message: 'It’s not you: we hit an unexpected problem.',
        tips: ['Press Try again in a moment.', 'If it keeps happening, call or WhatsApp us.'],
        retry: true,
    },
};

export function showError(detail) {
    window.dispatchEvent(new CustomEvent('app-error', { detail }));
}

// fetch() that opens the pop-up for network failures, expired pages, rate limits and server errors.
// Returns the Response as usual (callers still check res.ok); aborted requests stay silent.
export async function friendlyFetch(url, options = {}) {
    let res;
    try {
        res = await fetch(url, options);
    } catch (e) {
        if (e.name !== 'AbortError') showError(navigator.onLine ? messages.network : messages.offline);
        throw e;
    }
    if (res.status >= 500 || res.status === 419 || res.status === 429) {
        let body = null;
        try { body = await res.clone().json(); } catch { /* not JSON */ }
        showError(body?.title ? body : messages.server);
    }
    return res;
}

export function registerErrorModal(Alpine) {
    Alpine.data('errorModal', () => ({
        open: false,
        offline: false,
        title: '',
        message: '',
        tips: [],
        retry: false,
        init() {
            window.addEventListener('app-error', (e) => this.show(e.detail));
            window.addEventListener('offline', () => { this.offline = true; this.show(messages.offline); });
            window.addEventListener('online', () => {
                if (this.offline) { this.offline = false; this.open = false; }
            });
        },
        show({ title, message, tips = [], retry = false }) {
            Object.assign(this, { title, message, tips, retry, open: true });
            this.$nextTick(() => this.$refs.primary?.focus());
        },
        close() {
            this.open = false;
        },
        reload() {
            location.reload();
        },
    }));
}
