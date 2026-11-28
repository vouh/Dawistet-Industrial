@php
    $editing = $quote->exists;
    $title = $editing ? "Quote {$quote->reference}" : 'New quote';
@endphp
<x-layouts.admin :title="$title" section="Quotes">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <a href="{{ route('admin.quotes.index') }}" class="font-mono text-xs uppercase tracking-[0.3em] text-molten-500 hover:underline">← All quotes</a>
            <h1 class="mt-2 font-display font-extrabold uppercase text-5xl sm:text-7xl leading-[.85]">{{ $editing ? $quote->reference : 'New quote' }}<span class="text-molten-500">.</span></h1>
            @if ($enquiry)
                <p class="mt-2 text-sm muted">From enquiry by <a class="underline hover:text-molten-500" href="{{ route('admin.enquiries.index') }}#enquiry-{{ $enquiry->id }}">{{ $enquiry->name }}</a> — {{ $enquiry->interest }}</p>
            @endif
        </div>
        @if ($editing)
            <span class="pill {{ $quote->status->value }}">{{ $quote->isExpired() ? 'Expired' : $quote->status->label() }}</span>
        @endif
    </div>

    <form method="POST" action="{{ $editing ? route('admin.quotes.update', $quote) : route('admin.quotes.store') }}" class="mt-8 grid xl:grid-cols-[minmax(0,1fr)_340px] gap-6 items-start"
          x-data="documentForm(@js(['items' => $items, 'products' => $products, 'discount' => old('discount', $quote->discount), 'vat_rate' => old('vat_rate', $quote->vat_rate)]))">
        @csrf
        @if ($editing) @method('PUT') @endif
        <input type="hidden" name="enquiry_id" value="{{ old('enquiry_id', $quote->enquiry_id) }}" />

        <div class="space-y-6 min-w-0">
            @include('admin.partials.customer-fields', ['doc' => $quote])
            @include('admin.partials.line-items')
            <section class="panel-flat p-5 sm:p-6">
                <label class="block">
                    <span class="a-label">Notes for the customer</span>
                    <textarea class="a-field min-h-[100px]" name="notes" placeholder="Delivery, installation, payment terms…">{{ old('notes', $quote->notes) }}</textarea>
                </label>
            </section>
        </div>

        <aside class="panel p-5 sm:p-6 space-y-4 xl:sticky xl:top-24">
            <div class="grid grid-cols-2 gap-3">
                <label class="block">
                    <span class="a-label">Status</span>
                    <select class="a-field" name="status">
                        @foreach (\App\Enums\QuoteStatus::cases() as $case)
                            <option value="{{ $case->value }}" @selected(old('status', $quote->status?->value ?? 'draft') === $case->value)>{{ $case->label() }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block">
                    <span class="a-label">Valid until</span>
                    <input class="a-field" type="date" name="valid_until" value="{{ old('valid_until', $quote->valid_until?->format('Y-m-d')) }}" />
                </label>
            </div>
            @include('admin.partials.totals')
            <button type="submit" class="btn btn-molten cut w-full py-4">{{ $editing ? 'Save quote' : 'Create quote' }}</button>
        </aside>
    </form>

    @if ($editing)
        <section class="mt-6 panel-flat p-5 sm:p-6 flex flex-wrap items-center gap-3" x-data="{ confirm: false }">
            <a href="{{ route('admin.quotes.print', $quote) }}" target="_blank" class="btn btn-ghost">Print / PDF ↗</a>
            @if ($url = $quote->customerWhatsappUrl($quote->whatsappSummary()))
                <a href="{{ $url }}" target="_blank" rel="noopener" class="btn btn-ghost">Send on WhatsApp ↗</a>
            @endif
            @if ($quote->order)
                <a href="{{ route('admin.orders.edit', $quote->order) }}" class="btn btn-ghost">View order {{ $quote->order->reference }} →</a>
            @else
                <form method="POST" action="{{ route('admin.quotes.convert', $quote) }}">
                    @csrf
                    <button class="btn btn-molten" title="Marks the quote accepted and creates an order with the same items">Accept &amp; create order →</button>
                </form>
            @endif
            <button type="button" class="btn btn-ghost hover:text-red-500! sm:ml-auto" @click="confirm = true">Delete quote</button>
            <form x-show="confirm" x-cloak method="POST" action="{{ route('admin.quotes.destroy', $quote) }}" class="w-full flex flex-wrap items-center gap-3 border-t line pt-4">
                @csrf @method('DELETE')
                <p class="flex-1 font-semibold" style="color:var(--danger)">Delete {{ $quote->reference }} permanently?{{ $quote->order ? ' The order stays.' : '' }}</p>
                <button type="button" class="btn btn-ghost" @click="confirm = false">Cancel</button>
                <button class="btn btn-danger">Delete</button>
            </form>
        </section>
    @endif
</x-layouts.admin>
