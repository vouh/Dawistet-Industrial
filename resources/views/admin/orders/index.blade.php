<x-layouts.admin title="Orders" section="Orders">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.3em] text-molten-500">// Jobs &amp; supplies</p>
            <h1 class="mt-2 font-display font-extrabold uppercase text-6xl sm:text-8xl leading-[.85]">Orders<span class="text-molten-500">.</span></h1>
        </div>
        <div class="flex items-center gap-3 self-start sm:self-auto">
            <div class="panel-flat px-4 py-2 text-right">
                <p class="font-mono text-[10px] uppercase tracking-widest muted">Outstanding</p>
                <p class="font-display font-extrabold text-2xl">KES {{ number_format($outstanding) }}</p>
            </div>
            <a href="{{ route('admin.orders.create') }}" class="btn btn-molten cut px-7 py-4 text-sm">+ New order</a>
        </div>
    </div>

    <form method="GET" class="mt-8 flex flex-col lg:flex-row gap-3 lg:items-center">
        @if ($status)<input type="hidden" name="status" value="{{ $status->value }}" />@endif
        <input name="q" value="{{ $q }}" type="search" class="a-field lg:max-w-sm" placeholder="Search reference or customer…" />
        <nav class="flex gap-2 overflow-x-auto pb-1" aria-label="Status">
            <a href="{{ route('admin.orders.index', array_filter(['q' => $q])) }}" class="chip" aria-current="{{ $status ? 'false' : 'true' }}">All · {{ $counts->sum() }}</a>
            @foreach (\App\Enums\OrderStatus::cases() as $case)
                <a href="{{ route('admin.orders.index', array_filter(['status' => $case->value, 'q' => $q])) }}" class="chip" aria-current="{{ $status === $case ? 'true' : 'false' }}">{{ $case->label() }} · {{ $counts[$case->value] ?? 0 }}</a>
            @endforeach
        </nav>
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
                <span class="min-w-0 truncate"><span class="font-semibold">{{ $order->customer_name }}</span>@if ($order->company)<span class="muted"> · {{ $order->company }}</span>@endif</span>
                <span class="md:text-right font-mono">KES {{ number_format($order->total) }}</span>
                <span class="hidden md:block"><span class="pill {{ $order->status->value }}">{{ $order->status->label() }}</span></span>
                <span class="hidden md:block"><span class="pill pay-{{ $pay }}">{{ $pay === 'partial' ? 'Part-paid' : ucfirst($pay) }}</span></span>
                <span class="hidden md:block font-mono text-sm muted">{{ $order->due_date?->format('j M') ?? '—' }}</span>
            </a>
        @empty
            <div class="py-20 text-center">
                <p class="font-display font-extrabold uppercase text-3xl">No orders {{ $status || $q ? 'found' : 'yet' }}</p>
                <p class="mt-1 muted">Accept a quote to create an order, or add one directly.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</x-layouts.admin>
