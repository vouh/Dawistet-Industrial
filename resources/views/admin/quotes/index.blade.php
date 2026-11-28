<x-layouts.admin title="Quotes" section="Quotes">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.3em] text-molten-500">// Quotations</p>
            <h1 class="mt-2 font-display font-extrabold uppercase text-6xl sm:text-8xl leading-[.85]">Quotes<span class="text-molten-500">.</span></h1>
        </div>
        <a href="{{ route('admin.quotes.create') }}" class="btn btn-molten cut px-7 py-4 text-sm self-start sm:self-auto">+ New quote</a>
    </div>

    <form method="GET" class="mt-8 flex flex-col lg:flex-row gap-3 lg:items-center">
        @if ($status)<input type="hidden" name="status" value="{{ $status->value }}" />@endif
        <input name="q" value="{{ $q }}" type="search" class="a-field lg:max-w-sm" placeholder="Search reference or customer…" />
        <nav class="flex gap-2 overflow-x-auto pb-1" aria-label="Status">
            <a href="{{ route('admin.quotes.index', array_filter(['q' => $q])) }}" class="chip" aria-current="{{ $status ? 'false' : 'true' }}">All · {{ $counts->sum() }}</a>
            @foreach (\App\Enums\QuoteStatus::cases() as $case)
                <a href="{{ route('admin.quotes.index', array_filter(['status' => $case->value, 'q' => $q])) }}" class="chip" aria-current="{{ $status === $case ? 'true' : 'false' }}">{{ $case->label() }} · {{ $counts[$case->value] ?? 0 }}</a>
            @endforeach
        </nav>
    </form>

    <div class="mt-4 panel overflow-hidden">
        <div class="hidden md:grid grid-cols-[110px_minmax(0,1fr)_140px_120px_130px] gap-4 px-5 py-3 border-b line font-mono text-[10px] uppercase tracking-[0.2em] muted panel-2">
            <span>Ref</span><span>Customer</span><span class="text-right">Total</span><span>Status</span><span>Valid until</span>
        </div>
        @forelse ($quotes as $quote)
            <a href="{{ route('admin.quotes.edit', $quote) }}" class="row grid grid-cols-[1fr_auto] md:grid-cols-[110px_minmax(0,1fr)_140px_120px_130px] gap-x-4 gap-y-1 items-center px-5 py-4 border-b line">
                <span class="font-mono font-semibold">{{ $quote->reference }}</span>
                <span class="md:hidden text-right"><span class="pill {{ $quote->status->value }}">{{ $quote->status->label() }}</span></span>
                <span class="min-w-0 truncate"><span class="font-semibold">{{ $quote->customer_name }}</span>@if ($quote->company)<span class="muted"> · {{ $quote->company }}</span>@endif
                    @if ($quote->order)<span class="ml-2 font-mono text-xs text-molten-500">→ {{ $quote->order->reference }}</span>@endif</span>
                <span class="md:text-right font-mono">KES {{ number_format($quote->total) }}</span>
                <span class="hidden md:block"><span class="pill {{ $quote->status->value }}">{{ $quote->isExpired() ? 'Expired' : $quote->status->label() }}</span></span>
                <span class="hidden md:block font-mono text-sm muted">{{ $quote->valid_until?->format('j M Y') ?? '—' }}</span>
            </a>
        @empty
            <div class="py-20 text-center">
                <p class="font-display font-extrabold uppercase text-3xl">No quotes {{ $status || $q ? 'found' : 'yet' }}</p>
                <p class="mt-1 muted">Create one here, or from an enquiry with “Create quote”.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $quotes->links() }}</div>
</x-layouts.admin>
