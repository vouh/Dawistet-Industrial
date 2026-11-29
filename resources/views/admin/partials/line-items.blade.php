{{-- Line-item editor with live totals. Must sit inside an element using x-data="documentForm(...)". --}}
<section class="panel-flat p-5 sm:p-6">
    <div class="flex items-end justify-between gap-4">
        <h2 class="font-display font-extrabold uppercase text-2xl">Items</h2>
        <button type="button" class="btn btn-ghost" @click="add()">+ Add line</button>
    </div>
    @error('items') <p class="a-error">{{ $message }}</p> @enderror
    @if ($errors->has('items.*'))
        <p class="a-error">{{ collect($errors->get('items.*'))->flatten()->unique()->implode(' ') }}</p>
    @endif

    <div class="mt-4 hidden md:grid grid-cols-[minmax(0,1fr)_90px_90px_120px_120px_40px] gap-2 font-mono text-[10px] uppercase tracking-[0.2em] muted">
        <span>Description</span><span>Qty</span><span>Unit</span><span>Unit price</span><span class="text-right">Line total</span><span></span>
    </div>

    <template x-for="(item, i) in items" :key="item.key">
        <div class="mt-3 md:mt-2 grid grid-cols-2 md:grid-cols-[minmax(0,1fr)_90px_90px_120px_120px_40px] gap-2 items-start border-t md:border-t-0 line pt-3 md:pt-0">
            <div class="col-span-2 md:col-span-1">
                <input type="hidden" :name="`items[${i}][product_id]`" :value="item.product_id ?? ''" />
                <input class="a-field" :name="`items[${i}][description]`" x-model="item.description" required maxlength="255" placeholder="Product or service" list="products-list" @change="matchProduct(item)" aria-label="Description" />
            </div>
            <input class="a-field" type="number" step="0.01" min="0.01" :name="`items[${i}][quantity]`" x-model.number="item.quantity" required aria-label="Quantity" />
            <input class="a-field" :name="`items[${i}][unit]`" x-model="item.unit" maxlength="20" placeholder="pc" aria-label="Unit" />
            <input class="a-field" type="number" step="1" min="0" max="{{ \App\Support\InputRules::MAX_AMOUNT }}" :name="`items[${i}][unit_price]`" x-model.number="item.unit_price" required aria-label="Unit price (KES)" />
            <p class="self-center text-right font-mono text-sm" x-text="money(lineTotal(item))"></p>
            <button type="button" class="icon-btn danger w-9! h-9! justify-self-end" @click="remove(i)" :disabled="items.length === 1" aria-label="Remove line" title="Remove line">✕</button>
        </div>
    </template>

    {{-- Typing a catalogue product's name fills in its price. --}}
    <datalist id="products-list">
        @foreach ($products as $product)
            <option value="{{ $product->name }}"></option>
        @endforeach
    </datalist>
    <p class="mt-3 text-sm muted">Start typing a product name to pick it from the catalogue, or type any item or service.</p>
</section>
