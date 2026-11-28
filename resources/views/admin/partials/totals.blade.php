{{-- Discount, VAT and live totals. Must sit inside x-data="documentForm(...)". --}}
<div class="grid grid-cols-2 gap-3">
    <label class="block">
        <span class="a-label">Discount (KES)</span>
        <input class="a-field" type="number" min="0" step="1" name="discount" x-model.number="discount" />
    </label>
    <label class="block">
        <span class="a-label">VAT %</span>
        <input class="a-field" type="number" min="0" max="100" step="1" name="vat_rate" x-model.number="vat_rate" placeholder="0 or 16" />
    </label>
</div>
<dl class="mt-4 space-y-1.5 text-sm">
    <div class="flex justify-between"><dt class="muted">Subtotal</dt><dd class="font-mono" x-text="money(subtotal)"></dd></div>
    <div class="flex justify-between" x-show="discountApplied"><dt class="muted">Discount</dt><dd class="font-mono" x-text="'− ' + money(discountApplied)"></dd></div>
    <div class="flex justify-between" x-show="vat"><dt class="muted" x-text="`VAT ${vat_rate}%`"></dt><dd class="font-mono" x-text="money(vat)"></dd></div>
    <div class="flex justify-between border-t line pt-2 mt-2"><dt class="font-display font-extrabold uppercase text-xl">Total</dt><dd class="font-display font-extrabold text-2xl" x-text="money(total)"></dd></div>
</dl>
