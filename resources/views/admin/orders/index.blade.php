@php
    $rows = $orders->map(function ($o) {
        $pay = $o->paymentStatus();

        return [
            'id' => $o->id,
            'reference' => $o->reference,
            'customer_name' => $o->customer_name,
            'company' => $o->company,
            'phone' => $o->phone,
            'email' => $o->email,
            'notes' => $o->notes,
            'website' => $o->isFromWebsite(),
            'status' => $o->status->value,
            'status_label' => $o->status->label(),
            'pay' => $pay,
            'pay_label' => $pay === 'partial' ? 'Part-paid' : ucfirst($pay),
            'created' => $o->created_at->format('j M Y, g:i a'),
            'due' => $o->due_date?->format('j M Y'),
            'items' => $o->items->map(fn ($i) => [
                'description' => $i->description,
                'quantity' => rtrim(rtrim((string) $i->quantity, '0'), '.'),
                'unit' => $i->unit,
                'unit_price' => number_format($i->unit_price),
                'line_total' => number_format($i->line_total),
            ])->all(),
            'subtotal' => number_format($o->subtotal),
            'discount' => $o->discount ? number_format($o->discount) : null,
            'vat' => $o->vat_amount ? number_format($o->vat_amount)." ({$o->vat_rate}%)" : null,
            'total' => number_format($o->total),
            'paid' => number_format($o->amount_paid),
            'balance' => number_format($o->balance()),
            'whatsapp' => $o->customerWhatsappUrl(),
            'edit_url' => route('admin.orders.edit', $o),
            'status_url' => route('admin.orders.status', $o),
            'print_url' => route('admin.orders.print', $o),
            'pdf_url' => route('admin.orders.pdf', $o),
            'destroy_url' => route('admin.orders.destroy', $o),
        ];
    })->keyBy('id');
@endphp
<x-layouts.admin title="Orders" section="Orders">
    <div x-data="{ view: null, confirm: null, selected: [], ids: @js($rows->keys()),
                   get allSelected() { return this.ids.length && this.selected.length === this.ids.length },
                   toggleAll() { this.selected = this.allSelected ? [] : [...this.ids] } }"
         @keydown.escape.window="view = null; confirm = null">

    {{-- Row 1: KPI cards + New order --}}
    <div class="flex flex-col sm:flex-row gap-3 sm:items-stretch">
        <div class="flex-1 grid grid-cols-2 lg:grid-cols-3 gap-px border line" style="background:var(--line)">
            <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Total orders</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $kpis['total'] }}</p></div>
            <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Open</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $kpis['open'] }}@if ($kpis['web_new'])<span class="ml-2 align-middle font-mono text-xs tracking-widest text-brand-400">{{ $kpis['web_new'] }} NEW FROM WEBSITE</span>@endif</p></div>
            <div class="col-span-2 lg:col-span-1 px-4 py-3 bg-brand-600 text-white"><p class="font-mono text-xs uppercase tracking-widest">Orders worth</p><p class="font-display font-extrabold text-2xl mt-1 truncate">KES {{ number_format($kpis['worth']) }}</p></div>
        </div>
        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary cut px-7 text-sm shrink-0">+ New order</a>
    </div>

    {{-- Row 2: search + status dropdown --}}
    <form method="GET" class="mt-3 flex flex-col sm:flex-row gap-3">
        <select name="status" class="a-field sm:w-64!" aria-label="Filter by status" onchange="this.form.requestSubmit()">
            <option value="">All statuses · {{ $counts->sum() }}</option>
            @foreach (\App\Enums\OrderStatus::cases() as $case)
                <option value="{{ $case->value }}" @selected($status === $case)>{{ $case->label() }} · {{ $counts[$case->value] ?? 0 }}</option>
            @endforeach
        </select>
        <noscript><button class="btn btn-ghost">Filter</button></noscript>
    </form>

    {{-- Bulk actions --}}
    <div x-show="selected.length" x-cloak x-transition class="mt-4 panel-2 px-5 py-3 flex items-center gap-3">
        <p class="flex-1 font-semibold" x-text="selected.length === 1 ? '1 order selected' : `${selected.length} orders selected`"></p>
        <button type="button" class="btn btn-ghost" @click="selected = []">Clear</button>
        <button type="button" class="btn btn-danger" @click="confirm = { bulk: true }">Delete selected</button>
    </div>

    <div class="mt-4 panel overflow-hidden">
        <div class="hidden md:grid grid-cols-[24px_110px_minmax(0,1fr)_140px_130px_120px_128px] gap-4 items-center px-5 py-3 border-b line font-mono text-xs uppercase tracking-[0.2em] muted panel-2">
            <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" :checked="allSelected" @change="toggleAll()" aria-label="Select all orders on this page" @disabled($orders->isEmpty()) />
            <span>Ref</span><span>Customer</span><span class="text-right">Total</span><span>Status</span><span>Payment</span><span class="text-right">Actions</span>
        </div>
        @forelse ($orders as $order)
            @php($pay = $order->paymentStatus())
            <div class="row grid grid-cols-[24px_1fr_auto] md:grid-cols-[24px_110px_minmax(0,1fr)_140px_130px_120px_128px] gap-x-4 gap-y-1 items-center px-5 py-4 border-b line cursor-pointer"
                 :class="selected.includes({{ $order->id }}) && 'panel-2'" @click="view = @js($rows[$order->id])">
                <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" value="{{ $order->id }}" x-model.number="selected" @click.stop aria-label="Select {{ $order->reference }}" />
                <span class="font-mono font-semibold">{{ $order->reference }}</span>
                <span class="md:hidden text-right">@include('admin.orders.status-select')</span>
                <span class="col-start-2 md:col-start-auto min-w-0 truncate"><span class="font-semibold">{{ $order->customer_name }}</span>@if ($order->company)<span class="muted"> · {{ $order->company }}</span>@endif @if ($order->isFromWebsite())<span class="ml-2 align-middle font-mono text-xs uppercase tracking-widest px-1.5 py-0.5 border line text-brand-400">Website</span>@endif</span>
                <span class="col-start-2 md:col-start-auto md:text-right font-mono">KES {{ number_format($order->total) }}</span>
                <span class="hidden md:block">@include('admin.orders.status-select')</span>
                <span class="hidden md:block"><span class="pill pay-{{ $pay }}">{{ $pay === 'partial' ? 'Part-paid' : ucfirst($pay) }}</span></span>
                <div class="col-start-3 row-start-2 md:col-start-auto md:row-start-auto flex items-center justify-end gap-2" @click.stop>
                    <button type="button" class="icon-btn w-9! h-9!" @click="view = @js($rows[$order->id])" aria-label="View {{ $order->reference }}" title="View">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    <a href="{{ route('admin.orders.edit', $order) }}" class="icon-btn w-9! h-9!" aria-label="Edit {{ $order->reference }}" title="Edit">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>
                    </a>
                    <button type="button" class="icon-btn danger w-9! h-9!" @click="confirm = @js($rows[$order->id])" aria-label="Delete {{ $order->reference }}" title="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="py-20 text-center">
                <p class="font-display font-extrabold uppercase text-xl sm:text-3xl">No orders {{ $status || $q ? 'found' : 'yet' }}</p>
                <p class="mt-1 muted">Add an order with “+ New order”.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>

    {{-- ORDER DETAILS --}}
    <div x-show="view" x-cloak x-transition.opacity class="overlay" @click="view = null"></div>
    <aside x-show="view" x-cloak class="dialog-card" role="dialog" aria-modal="true" aria-labelledby="order-title"
           x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 scale-95"
           x-transition:leave="transition duration-150 ease-in" x-transition:leave-end="opacity-0 scale-95">
        <template x-if="view">
            <div class="flex flex-col min-h-0">
                <div class="brand-bar h-1.5"></div>
                <div class="flex items-start justify-between gap-4 px-6 py-5 border-b line">
                    <div class="min-w-0">
                        <p class="font-mono text-xs uppercase tracking-[0.3em] text-brand-400" x-text="view.created"></p>
                        <h2 id="order-title" class="font-display font-extrabold uppercase text-xl sm:text-3xl leading-none mt-1" x-text="view.reference"></h2>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span x-show="view.website" class="pill sent">Website</span>
                            <span class="pill" :class="view.status" x-text="view.status_label"></span>
                            <span class="pill" :class="'pay-' + view.pay" x-text="view.pay_label"></span>
                        </div>
                    </div>
                    <button type="button" class="icon-btn shrink-0" @click="view = null" aria-label="Close">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>

                <div class="flex-1 min-h-0 overflow-y-auto px-6 py-5 space-y-6">
                    <dl class="grid grid-cols-[100px_1fr] gap-x-4 gap-y-2 text-sm">
                        <dt class="muted">Customer</dt><dd class="font-semibold" x-text="view.customer_name"></dd>
                        <template x-if="view.company"><dt class="muted">Company</dt></template><template x-if="view.company"><dd x-text="view.company"></dd></template>
                        <dt class="muted">Phone</dt><dd><a :href="'tel:' + view.phone" class="hover:text-brand-400 font-mono" x-text="view.phone"></a></dd>
                        <template x-if="view.email"><dt class="muted">Email</dt></template><template x-if="view.email"><dd class="break-all"><a :href="'mailto:' + view.email" class="hover:text-brand-400" x-text="view.email"></a></dd></template>
                        <template x-if="view.due"><dt class="muted">Due</dt></template><template x-if="view.due"><dd x-text="view.due"></dd></template>
                    </dl>

                    <div>
                        <p class="a-label">Items</p>
                        <div class="border-t line">
                            <template x-for="item in view.items">
                                <div class="flex justify-between gap-4 py-2.5 border-b line text-sm">
                                    <div class="min-w-0">
                                        <p class="font-semibold" x-text="item.description"></p>
                                        <p class="muted font-mono text-xs" x-text="`${item.quantity}${item.unit ? ' ' + item.unit : ''} × KES ${item.unit_price}`"></p>
                                    </div>
                                    <p class="font-mono shrink-0" x-text="'KES ' + item.line_total"></p>
                                </div>
                            </template>
                        </div>
                        <dl class="mt-3 ml-auto max-w-xs space-y-1 text-sm">
                            <div class="flex justify-between"><dt class="muted">Subtotal</dt><dd class="font-mono" x-text="'KES ' + view.subtotal"></dd></div>
                            <div x-show="view.discount" class="flex justify-between"><dt class="muted">Discount</dt><dd class="font-mono" x-text="'− KES ' + view.discount"></dd></div>
                            <div x-show="view.vat" class="flex justify-between"><dt class="muted">VAT</dt><dd class="font-mono" x-text="'KES ' + view.vat"></dd></div>
                            <div class="flex justify-between pt-1 border-t line font-semibold"><dt>Total</dt><dd class="font-mono" x-text="'KES ' + view.total"></dd></div>
                            <div class="flex justify-between"><dt class="muted">Paid</dt><dd class="font-mono" x-text="'KES ' + view.paid"></dd></div>
                            <div class="flex justify-between font-semibold"><dt>Balance</dt><dd class="font-mono" x-text="'KES ' + view.balance"></dd></div>
                        </dl>
                    </div>

                    <form method="POST" :action="view.status_url">
                        @csrf @method('PATCH')
                        <label for="order-status" class="a-label">Status</label>
                        <select id="order-status" name="status" class="a-field" onchange="this.form.requestSubmit()">
                            @foreach (\App\Enums\OrderStatus::cases() as $case)
                                <option value="{{ $case->value }}" :selected="view.status === @js($case->value)">{{ $case->label() }}</option>
                            @endforeach
                        </select>
                    </form>

                    <div x-show="view.notes">
                        <p class="a-label">Notes</p>
                        <p class="text-sm whitespace-pre-line panel-2 p-3" x-text="view.notes"></p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 px-6 py-4 border-t line">
                    <a :href="view.edit_url" class="btn btn-primary cut flex-1">Edit order</a>
                    <button type="button" x-data="pdfDownload" :disabled="busy"
                            @click="download(view.pdf_url, `Dawistet-Order-${view.reference}.pdf`)"
                            class="btn btn-ghost inline-flex items-center gap-2">
                        <svg x-show="busy" x-cloak class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"/></svg>
                        <svg x-show="done && !busy" x-cloak class="w-4 h-4 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="busy ? 'Generating PDF…' : (done ? 'Downloaded' : 'Download PDF')">Download PDF</span>
                    </button>
                    <a x-show="view.whatsapp" :href="view.whatsapp" target="_blank" rel="noopener" class="btn btn-ghost">WhatsApp ↗</a>
                    <button type="button" class="btn btn-ghost hover:text-red-500!" @click="confirm = view">Delete</button>
                </div>
            </div>
        </template>
    </aside>

    {{-- DELETE CONFIRM (single or bulk) --}}
    <div x-show="confirm" x-cloak x-transition.opacity class="overlay z-[80]!" @click="confirm = null"></div>
    <div x-show="confirm" x-cloak x-transition class="modal panel p-7 z-[90]!" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title">
        <p class="font-mono text-xs uppercase tracking-[0.3em]" style="color:var(--danger)">Can’t be undone</p>
        <h3 id="confirm-title" class="mt-2 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none"
            x-text="confirm?.bulk ? (selected.length === 1 ? 'Delete 1 order?' : `Delete ${selected.length} orders?`) : `Delete ${confirm?.reference}?`"></h3>
        <form method="POST" :action="confirm?.bulk ? @js(route('admin.orders.bulk-destroy')) : confirm?.destroy_url" class="mt-6 flex gap-3">
            @csrf @method('DELETE')
            <template x-if="confirm?.bulk">
                <div><template x-for="id in selected"><input type="hidden" name="ids[]" :value="id" /></template></div>
            </template>
            <button type="button" class="btn btn-ghost flex-1" @click="confirm = null">Cancel</button>
            <button type="submit" class="btn btn-danger flex-1">Delete</button>
        </form>
    </div>
    </div>
</x-layouts.admin>
