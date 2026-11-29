{{-- Status pill that changes the order's status when a new one is picked. --}}
<form method="POST" action="{{ route('admin.orders.status', $order) }}" @click.stop class="inline-block">
    @csrf @method('PATCH')
    <label class="pill {{ $order->status->value }} relative pr-6! cursor-pointer hover:border-[var(--line-strong)]" title="Change status">
        <span class="sr-only">Status of {{ $order->reference }}</span>
        <select name="status" onchange="this.form.requestSubmit()" class="appearance-none bg-transparent border-0 p-0 cursor-pointer uppercase tracking-[.1em] text-[11px] font-mono text-inherit focus:outline-none">
            @foreach (\App\Enums\OrderStatus::cases() as $case)
                <option value="{{ $case->value }}" @selected($order->status === $case) class="text-[var(--text)] bg-[var(--panel)]">{{ $case->label() }}</option>
            @endforeach
        </select>
        <svg class="w-3 h-3 absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
    </label>
</form>
