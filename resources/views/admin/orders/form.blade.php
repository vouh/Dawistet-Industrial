@php
    $editing = $order->exists;
    $title = $editing ? "Order {$order->reference}" : 'New order';
@endphp
<x-layouts.admin :title="$title" section="Orders">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-sm muted hover:text-brand-400">← All orders</a>
            <h2 class="mt-1 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none">{{ $editing ? $order->reference : 'New order' }}</h2>
        </div>
        @if ($editing)
            <div class="flex gap-2">
                @if ($order->isFromWebsite())<span class="pill sent">Website order</span>@endif
                <span class="pill {{ $order->status->value }}">{{ $order->status->label() }}</span>
                <span class="pill pay-{{ $order->paymentStatus() }}">{{ $order->paymentStatus() === 'partial' ? 'Part-paid' : ucfirst($order->paymentStatus()) }}</span>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ $editing ? route('admin.orders.update', $order) : route('admin.orders.store') }}" class="mt-6 grid xl:grid-cols-[minmax(0,1fr)_340px] gap-6 items-start"
          x-data="documentForm(@js(['items' => $items, 'products' => $products, 'discount' => old('discount', $order->discount), 'vat_rate' => old('vat_rate', $order->vat_rate)]))">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-6 min-w-0">
            @include('admin.partials.customer-fields', ['doc' => $order])
            @include('admin.partials.line-items')
            <section class="panel-flat p-5 sm:p-6">
                <label class="block">
                    <span class="a-label">Notes</span>
                    <textarea class="a-field min-h-[100px]" name="notes" maxlength="5000" placeholder="Site address, delivery or installation details…">{{ old('notes', $order->notes) }}</textarea>
                </label>
            </section>
        </div>

        <aside class="panel p-5 sm:p-6 space-y-4 xl:sticky xl:top-24" x-data="{ paid: {{ (int) old('amount_paid', $order->amount_paid ?? 0) }} }">
            <div class="grid grid-cols-2 gap-3">
                <label class="block">
                    <span class="a-label">Status</span>
                    <select class="a-field" name="status">
                        @foreach (\App\Enums\OrderStatus::cases() as $case)
                            <option value="{{ $case->value }}" @selected(old('status', $order->status?->value ?? 'pending') === $case->value)>{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="a-label">Due date</span>
                    <input class="a-field" type="date" name="due_date" value="{{ old('due_date', $order->due_date?->format('Y-m-d')) }}" />
                </label>
            </div>
            @include('admin.partials.totals')
            <label class="block border-t line pt-4">
                <span class="a-label">Amount paid (KES)</span>
                <input class="a-field" type="number" min="0" max="{{ \App\Support\InputRules::MAX_AMOUNT }}" step="1" name="amount_paid" x-model.number="paid" required />
                @error('amount_paid') <p class="a-error">{{ $message }}</p> @enderror
            </label>
            <div class="flex justify-between text-sm"><span class="muted">Balance due</span><span class="font-mono font-semibold" x-text="money(Math.max(0, total - (Number(paid) || 0)))"></span></div>
            <button type="submit" class="btn btn-primary cut w-full py-4">{{ $editing ? 'Save order' : 'Create order' }}</button>
        </aside>
    </form>

    @if ($editing)
        <section class="mt-6 panel-flat p-5 sm:p-6 flex flex-wrap items-center gap-3" x-data="{ confirm: false }">
            <button type="button" x-data="pdfDownload" :disabled="busy"
                    @click="download(@js(route('admin.orders.pdf', $order)), @js('Dawistet-Order-'.$order->reference.'.pdf'))"
                    class="btn btn-ghost inline-flex items-center gap-2">
                <svg x-show="busy" x-cloak class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"/></svg>
                <svg x-show="done && !busy" x-cloak class="w-4 h-4 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span x-text="busy ? 'Generating PDF…' : (done ? 'Downloaded' : 'Download PDF')">Download PDF</span>
            </button>
            <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn btn-ghost">Preview ↗</a>
            @if ($url = $order->customerWhatsappUrl())
                <a href="{{ $url }}" target="_blank" rel="noopener" class="btn btn-ghost">WhatsApp customer ↗</a>
            @endif
            <button type="button" class="btn btn-ghost hover:text-red-500! sm:ml-auto" @click="confirm = true">Delete order</button>
            <form x-show="confirm" x-cloak method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="w-full flex flex-wrap items-center gap-3 border-t line pt-4">
                @csrf @method('DELETE')
                <p class="flex-1 font-semibold" style="color:var(--danger)">Delete {{ $order->reference }} permanently?</p>
                <button type="button" class="btn btn-ghost" @click="confirm = false">Cancel</button>
                <button class="btn btn-danger">Delete</button>
            </form>
        </section>
    @endif
</x-layouts.admin>
