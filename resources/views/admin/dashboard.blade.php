<x-layouts.admin title="Overview" section="Overview">
    <div>
        <p class="font-mono text-xs uppercase tracking-[0.3em] text-molten-500">// Control room</p>
        <h1 class="mt-2 font-display font-extrabold uppercase text-6xl sm:text-8xl leading-[.85]">Overview<span class="text-molten-500">.</span></h1>
    </div>

    <div class="mt-8 grid grid-cols-2 lg:grid-cols-4 gap-px border line" style="background:var(--line)">
        <a href="{{ route('admin.products.index') }}" class="p-5 hover:opacity-90" style="background:var(--panel)">
            <p class="font-mono text-[10px] uppercase tracking-widest muted">Products</p>
            <p class="font-display font-extrabold text-5xl mt-1">{{ $stats['products'] }}</p>
        </a>
        <a href="{{ route('admin.products.index', ['status' => 'published']) }}" class="p-5 hover:opacity-90" style="background:var(--panel)">
            <p class="font-mono text-[10px] uppercase tracking-widest muted">Live on site</p>
            <p class="font-display font-extrabold text-5xl mt-1" style="color:var(--ok)">{{ $stats['published'] }}</p>
        </a>
        <a href="{{ route('admin.enquiries.index') }}" class="p-5 hover:opacity-90" style="background:var(--panel)">
            <p class="font-mono text-[10px] uppercase tracking-widest muted">Enquiries</p>
            <p class="font-display font-extrabold text-5xl mt-1">{{ $stats['enquiries'] }}</p>
        </a>
        <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="p-5 bg-molten-500 text-ink-950 hover:bg-molten-400">
            <p class="font-mono text-[10px] uppercase tracking-widest">New — needs reply</p>
            <p class="font-display font-extrabold text-5xl mt-1">{{ $stats['new'] }}</p>
        </a>
    </div>
    <div class="mt-px grid grid-cols-2 lg:grid-cols-4 gap-px border border-t-0 line" style="background:var(--line)">
        <a href="{{ route('admin.quotes.index', ['status' => 'sent']) }}" class="p-5 hover:opacity-90" style="background:var(--panel)">
            <p class="font-mono text-[10px] uppercase tracking-widest muted">Quotes awaiting reply</p>
            <p class="font-display font-extrabold text-5xl mt-1">{{ $stats['quotes_sent'] }}</p>
        </a>
        <a href="{{ route('admin.quotes.index', ['status' => 'accepted']) }}" class="p-5 hover:opacity-90" style="background:var(--panel)">
            <p class="font-mono text-[10px] uppercase tracking-widest muted">Quotes accepted</p>
            <p class="font-display font-extrabold text-5xl mt-1" style="color:var(--ok)">{{ $stats['quotes_accepted'] }}</p>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="p-5 hover:opacity-90" style="background:var(--panel)">
            <p class="font-mono text-[10px] uppercase tracking-widest muted">Open orders</p>
            <p class="font-display font-extrabold text-5xl mt-1">{{ $stats['orders_open'] }}</p>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="p-5 hover:opacity-90" style="background:var(--panel)">
            <p class="font-mono text-[10px] uppercase tracking-widest muted">Balance outstanding</p>
            <p class="font-display font-extrabold text-3xl sm:text-4xl mt-2">KES {{ number_format($stats['outstanding']) }}</p>
        </a>
    </div>

    <div class="mt-10 flex items-end justify-between gap-4">
        <h2 class="font-display font-extrabold uppercase text-3xl">Latest enquiries</h2>
        <a href="{{ route('admin.enquiries.index') }}" class="font-mono text-xs uppercase tracking-widest muted hover:text-molten-500">View all →</a>
    </div>
    <div class="mt-4 panel overflow-hidden">
        @forelse ($recent as $enquiry)
            <a href="{{ route('admin.enquiries.index') }}#enquiry-{{ $enquiry->id }}" class="row flex items-center gap-4 px-5 py-4 border-b line last:border-b-0">
                <span class="pill {{ $enquiry->status->value }} shrink-0">{{ $enquiry->status->label() }}</span>
                <span class="min-w-0 flex-1">
                    <span class="block font-semibold truncate">{{ $enquiry->name }}@if ($enquiry->company)<span class="muted font-normal"> · {{ $enquiry->company }}</span>@endif</span>
                    <span class="block text-sm muted truncate">{{ $enquiry->interest }} — {{ $enquiry->message }}</span>
                </span>
                <span class="hidden sm:block font-mono text-xs muted shrink-0">{{ $enquiry->created_at->diffForHumans() }}</span>
            </a>
        @empty
            <div class="py-16 text-center">
                <p class="font-display font-extrabold uppercase text-3xl">No enquiries yet</p>
                <p class="mt-1 muted">Quote requests from the contact page will appear here.</p>
            </div>
        @endforelse
    </div>
</x-layouts.admin>
