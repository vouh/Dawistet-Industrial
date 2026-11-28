@php
    $editing = $order->exists;
    $title = $editing ? "Order {$order->reference}" : 'New order';
@endphp
<x-layouts.admin :title="$title" section="Orders">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="font-mono text-xs uppercase tracking-[0.3em] text-molten-500 hover:underline">← All orders</a>
            <h1 class="mt-2 font-display font-extrabold uppercase text-5xl sm:text-7xl leading-[.85]">{{ $editing ? $order->reference : 'New order' }}<span class="text-molten-500">.</span></h1>
            @if ($order->quote)
                <p class="mt-2 text-sm muted">From quote <a class="underline hover:text-molten-500" href="{{ route('admin.quotes.edit', $order->quote) }}">{{ $order->quote->reference }}</a></p>
            @endif
        </div>
        @if ($editing)
            <div class="flex gap-2">
                <span class="pill {{ $order->status->value }}">{{ $order->status->label() }}</span>
                <span class="pill pay-{{ $order->paymentStatus() }}">{{ $order->paymentStatus() === 'partial' ? 'Part-paid' : ucfirst($order->paymentStatus()) }}</span>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ $editing ? route('admin.orders.update', $order) : route('admin.orders.store') }}" class="mt-8 grid xl:grid-cols-[minmax(0,1fr)_340px] gap-6 items-start"
          x-data="documentForm(@js(['items' => $items, 'products' => $products, 'discount' => old('discount', $order->discount), 'vat_rate' => old('vat_rate', $order->vat_rate)]))">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-6 min-w-0">
            @include('admin.partials.customer-fields', ['doc' => $order])
            @include('admin.partials.line-items')
            <section class="panel-flat p-5 sm:p-6">
                <label class="block">
                    <span class="a-label">Notes</span>
                    <textarea class="a-field min-h-[100px]" name="notes" placeholder="Site address, delivery or installation details…">{{ old('notes', $order->notes) }}</textarea>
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
                <input class="a-field" type="number" min="0" step="1" name="amount_paid" x-model.number="paid" required />
                @error('amount_paid') <p class="a-error">{{ $message }}</p> @enderror
            </label>
            <div class="flex justify-between text-sm"><span class="muted">Balance due</span><span class="font-mono font-semibold" x-text="money(Math.max(0, total - (Number(paid) || 0)))"></span></div>
            <button type="submit" class="btn btn-molten cut w-full py-4">{{ $editing ? 'Save order' : 'Create order' }}</button>
        </aside>
    </form>

    @if ($editing)
        <section class="mt-6 panel-flat p-5 sm:p-6 flex flex-wrap items-center gap-3" x-data="{ confirm: false }">
            <a href="{{ route('admin.orders.print', $order) }}" target="_blank" class="btn btn-ghost">Print / PDF ↗</a>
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
