{{-- Bottom-right install prompt: shows when the browser can install the PWA and the visitor has not installed or recently dismissed it. --}}
<div x-data="pwaInstall"
     x-cloak
     x-show="open"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 translate-y-3"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 translate-y-3"
     class="fixed bottom-24 right-4 sm:right-5 z-50 w-[min(100%-2rem,22rem)]"
     role="dialog"
     aria-label="Install Dawistet app"
     aria-modal="false">
    <div class="relative rounded-2xl bg-white text-[#1f1a17] shadow-[0_18px_50px_-12px_rgba(7,9,12,.45)] border border-black/5 p-4 sm:p-5">
        <button type="button"
                class="absolute top-2.5 right-2.5 w-8 h-8 grid place-items-center rounded-full text-[#5f5a55] hover:bg-black/5 transition"
                @click="dismiss()"
                aria-label="Close">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>

        <div class="flex gap-3 pr-6">
            <img src="{{ asset('icons/icon-192.png') }}" alt="" width="48" height="48" class="w-12 h-12 rounded-xl shrink-0 bg-white border border-black/5 object-contain" />
            <div class="min-w-0">
                <p class="font-semibold text-[15px] sm:text-base leading-snug text-[#1f1a17]">Get the Dawistet app</p>
                <p class="mt-1 text-sm leading-snug text-[#5f5a55]">Browse products and request quotes from your home screen — free, no app store needed.</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2">
            <button type="button"
                    class="inline-flex items-center justify-center rounded-xl border border-black/15 bg-white px-3 py-2.5 text-sm font-semibold text-[#1f1a17] hover:bg-black/[0.03] transition"
                    @click="dismiss()">
                Not now
            </button>
            <button type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#cc4a0b] hover:bg-[#a83c0b] px-3 py-2.5 text-sm font-semibold text-white transition"
                    @click="install()">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v10m0 0l-3.5-3.5M12 14l3.5-3.5M5 18h14"/></svg>
                Install
            </button>
        </div>
    </div>
</div>
