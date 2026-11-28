<x-layouts.admin title="Search" section="Search">
    {{-- Full-width box for phones (the top-bar box is hidden on small screens) --}}
    <form method="GET" action="{{ route('admin.search') }}" role="search" class="md:hidden mb-6">
        <label for="search-page-q" class="sr-only">Search the admin</label>
        <input id="search-page-q" name="q" type="search" value="{{ $q }}" class="a-field" placeholder="Search products, enquiries, quotes, orders…" autofocus />
    </form>

    @if (mb_strlen($q) < 2)
        <div class="panel py-20 text-center">
            <p class="font-display font-extrabold uppercase text-3xl">Search the admin</p>
            <p class="mt-1 muted">Type at least 2 characters: a product name, customer, phone number or reference such as Q-0001.</p>
        </div>
    @elseif ($total === 0)
        <div class="panel py-20 text-center">
            <p class="font-display font-extrabold uppercase text-3xl">No results</p>
            <p class="mt-1 muted">Nothing matches “{{ $q }}”.</p>
        </div>
    @else
        <p class="text-sm muted">{{ $total }} {{ Str::plural('result', $total) }} for “<span class="font-semibold" style="color:var(--text)">{{ $q }}</span>”</p>

        <div class="mt-4 grid lg:grid-cols-2 gap-6">
            @foreach ([
                'products' => ['Products', route('admin.products.index', ['q' => $q])],
                'enquiries' => ['Enquiries', route('admin.enquiries.index')],
                'quotes' => ['Quotes', route('admin.quotes.index', ['q' => $q])],
                'orders' => ['Orders', route('admin.orders.index', ['q' => $q])],
            ] as $key => [$label, $moreUrl])
                @continue($results[$key]->isEmpty())
                <section class="panel overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-3 border-b line panel-2">
                        <h2 class="font-display font-extrabold uppercase text-xl">{{ $label }} <span class="muted text-base">· {{ $results[$key]->count() }}</span></h2>
                        <a href="{{ $moreUrl }}" class="text-sm muted hover:text-molten-500">Open {{ strtolower($label) }} →</a>
                    </div>
                    @foreach ($results[$key] as $item)
                        @switch($key)
                            @case('products')
                                <a href="{{ route('admin.products.index', ['q' => $item->name]) }}" class="row flex items-center justify-between gap-4 px-5 py-3 border-b line last:border-b-0">
                                    <span class="min-w-0"><span class="block font-semibold truncate">{{ $item->name }}</span><span class="block text-sm muted truncate">{{ $item->category->label() }}{{ $item->spec ? ' · '.$item->spec : '' }}</span></span>
                                    <span class="pill {{ $item->status }} shrink-0">{{ $item->status }}</span>
                                </a>
                                @break
                            @case('enquiries')
                                <a href="{{ route('admin.enquiries.index') }}#enquiry-{{ $item->id }}" class="row flex items-center justify-between gap-4 px-5 py-3 border-b line last:border-b-0">
                                    <span class="min-w-0"><span class="block font-semibold truncate">{{ $item->name }}{{ $item->company ? ' · '.$item->company : '' }}</span><span class="block text-sm muted truncate">{{ $item->interest }} — {{ $item->message }}</span></span>
                                    <span class="pill {{ $item->status->value }} shrink-0">{{ $item->status->label() }}</span>
                                </a>
                                @break
                            @default
                                <a href="{{ $key === 'quotes' ? route('admin.quotes.edit', $item) : route('admin.orders.edit', $item) }}" class="row flex items-center justify-between gap-4 px-5 py-3 border-b line last:border-b-0">
                                    <span class="min-w-0"><span class="block font-semibold truncate"><span class="font-mono">{{ $item->reference }}</span> · {{ $item->customer_name }}</span><span class="block text-sm muted truncate">KES {{ number_format($item->total) }} · {{ $item->created_at->format('j M Y') }}</span></span>
                                    <span class="pill {{ $item->status->value }} shrink-0">{{ $item->status->label() }}</span>
                                </a>
                        @endswitch
                    @endforeach
                </section>
            @endforeach
        </div>
    @endif
</x-layouts.admin>
