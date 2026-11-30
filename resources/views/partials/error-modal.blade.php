{{-- Friendly pop-up for problems that aren't form mistakes (offline, server errors, expired page).
     Opened by resources/js/error-modal.js. Fixed colours (not bg-white/text-white) so the light
     theme's class remapping leaves it alone. --}}
<div x-data="errorModal" x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[100] grid place-items-center p-4" @keydown.escape.window="close()">
    <div class="absolute inset-0 bg-[rgba(7,9,12,.5)] backdrop-blur-sm" @click="close()" aria-hidden="true"></div>
    <div role="alertdialog" aria-modal="true" aria-labelledby="app-error-title" aria-describedby="app-error-msg"
         class="relative w-full max-w-md overflow-hidden rounded-2xl bg-[#fff] text-[#1f1a17] shadow-[0_30px_80px_-20px_rgba(7,9,12,.55)]">
        <div class="h-1.5 bg-[repeating-linear-gradient(-45deg,#cc4a0b_0_14px,#07090c_14px_28px)]"></div>
        <div class="p-7">
            <div class="w-12 h-12 rounded-xl grid place-items-center bg-[#fff4ec] text-[#cc4a0b]" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
            </div>
            <h2 id="app-error-title" class="mt-4 font-display font-extrabold text-2xl leading-tight" x-text="title"></h2>
            <p id="app-error-msg" class="mt-2 text-[#5f5a55] leading-relaxed" x-text="message"></p>
            <ul x-show="tips.length" class="mt-4 list-disc pl-8 pr-4 py-3 rounded-xl bg-[#fbf8f5] border border-[rgba(60,45,35,.14)] text-sm leading-relaxed">
                <template x-for="tip in tips" :key="tip"><li x-text="tip"></li></template>
            </ul>
            <div class="mt-6 flex gap-3">
                <button x-show="retry" x-ref="primary" type="button" @click="reload()"
                        class="flex-1 min-h-11 rounded-lg bg-[#cc4a0b] hover:bg-[#a83c0b] text-[#fff] font-semibold shadow-[inset_0_-3px_0_#ffb23f] cursor-pointer">Try again</button>
                <button type="button" @click="close()"
                        class="flex-1 min-h-11 rounded-lg border border-[rgba(60,45,35,.2)] bg-[#fff] text-[#1f1a17] font-semibold hover:border-[#cc4a0b] cursor-pointer">Close</button>
            </div>
            <p class="mt-5 pt-4 border-t border-[rgba(60,45,35,.14)] text-[13px] text-[#5f5a55]">
                Need help now? Call <a class="font-semibold text-[#cc4a0b]" href="tel:+{{ config('site.phone_intl') }}">{{ config('site.phone') }}</a>
                or <a class="font-semibold text-[#cc4a0b]" href="https://wa.me/{{ config('site.phone_intl') }}" target="_blank" rel="noopener">WhatsApp us</a>.
            </p>
        </div>
    </div>
</div>
