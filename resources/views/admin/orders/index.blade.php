<x-layouts.admin title="Orders" section="Orders">
    {{-- Row 1: KPI cards + New order --}}
    <div class="flex flex-col sm:flex-row gap-3 sm:items-stretch">
        <div class="flex-1 grid grid-cols-2 lg:grid-cols-4 gap-px border line" style="background:var(--line)">
            <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-[10px] uppercase tracking-widest muted">Total orders</p><p class="font-display font-extrabold text-3xl">{{ $kpis['total'] }}</p></div>
            <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-[10px] uppercase tracking-widest muted">Open</p><p class="font-display font-extrabold text-3xl">{{ $kpis['open'] }}@if ($kpis['web_new'])<span class="ml-2 align-middle font-mono text-[10px] tracking-widest text-brand-400">{{ $kpis['web_new'] }} NEW FROM WEBSITE</span>@endif</p></div>
            <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-[10px] uppercase tracking-widest muted">Collected</p><p class="font-display font-extrabold text-2xl mt-1 truncate" style="color:var(--ok)">KES {{ number_format($kpis['collected']) }}</p></div>
            <div class="px-4 py-3 bg-brand-600 text-white"><p class="font-mono text-[10px] uppercase tracking-widest">Outstanding</p><p class="font-display font-extrabold text-2xl mt-1 truncate">KES {{ number_format($kpis['outstanding']) }}</p></div>
        </div>
        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary cut px-7 text-sm shrink-0">+ New order</a>
    </div>

    {{-- Row 2: search + status dropdown --}}
    <form method="GET" class="mt-3 flex flex-col sm:flex-row gap-3">
        <label class="relative flex-1">
            <span class="sr-only">Search orders</span>
            <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <input name="q" value="{{ $q }}" type="search" class="a-field pl-10!" placeholder="Search reference, customer or phone…" />
        </label>
        <select name="status" class="a-field sm:w-64!" aria-label="Filter by status" onchange="this.form.requestSubmit()">
            <option value="">All statuses · {{ $counts->sum() }}</option>
            @foreach (\App\Enums\OrderStatus::cases() as $case)
                <option value="{{ $case->value }}" @selected($status === $case)>{{ $case->label() }} · {{ $counts[$case->value] ?? 0 }}</option>
            @endforeach
        </select>
        <noscript><button class="btn btn-ghost">Filter</button></noscript>
    </form>

    <div class="mt-4 panel overflow-hidden">
        <div class="hidden md:grid grid-cols-[110px_minmax(0,1fr)_140px_130px_120px_110px] gap-4 px-5 py-3 border-b line font-mono text-[10px] uppercase tracking-[0.2em] muted panel-2">
            <span>Ref</span><span>Customer</span><span class="text-right">Total</span><span>Status</span><span>Payment</span><span>Due</span>
        </div>
        @forelse ($orders as $order)
            @php($pay = $order->paymentStatus())
            <a href="{{ route('admin.orders.edit', $order) }}" class="row grid grid-cols-[1fr_auto] md:grid-cols-[110px_minmax(0,1fr)_140px_130px_120px_110px] gap-x-4 gap-y-1 items-center px-5 py-4 border-b line">
                <span class="font-mono font-semibold">{{ $order->reference }}</span>
                <span class="md:hidden text-right"><span class="pill {{ $order->status->value }}">{{ $order->status->label() }}</span></span>
                <span class="min-w-0 truncate"><span class="font-semibold">{{ $order->customer_name }}</span>@if ($order->company)<span class="muted"> · {{ $order->company }}</span>@endif @if ($order->isFromWebsite())<span class="ml-2 align-middle font-mono text-[10px] uppercase tracking-widest px-1.5 py-0.5 border line text-brand-400">Website</span>@endif</span>
                <span class="md:text-right font-mono">KES {{ number_format($order->total) }}</span>
                <span class="hidden md:block"><span class="pill {{ $order->status->value }}">{{ $order->status->label() }}</span></span>
                <span class="hidden md:block"><span class="pill pay-{{ $pay }}">{{ $pay === 'partial' ? 'Part-paid' : ucfirst($pay) }}</span></span>
                <span class="hidden md:block font-mono text-sm muted">{{ $order->due_date?->format('j M') ?? '—' }}</span>
            </a>
        @empty
            <div class="py-20 text-center">
                <p class="font-display font-extrabold uppercase text-3xl">No orders {{ $status || $q ? 'found' : 'yet' }}</p>
                <p class="mt-1 muted">Add an order with “+ New order”.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</x-layouts.admin>
