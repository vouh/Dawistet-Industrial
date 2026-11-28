<x-layouts.admin title="Enquiries" section="Enquiries">
    <div>
        <p class="font-mono text-xs uppercase tracking-[0.3em] text-molten-500">// Quote requests</p>
        <h1 class="mt-2 font-display font-extrabold uppercase text-6xl sm:text-8xl leading-[.85]">Enquiries<span class="text-molten-500">.</span></h1>
    </div>

    <div class="mt-8 flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.enquiries.index') }}" class="chip" aria-current="{{ $status ? 'false' : 'true' }}">All · {{ $counts->sum() }}</a>
        @foreach (\App\Enums\EnquiryStatus::cases() as $case)
            <a href="{{ route('admin.enquiries.index', ['status' => $case->value]) }}" class="chip" aria-current="{{ $status === $case ? 'true' : 'false' }}">{{ $case->label() }} · {{ $counts[$case->value] ?? 0 }}</a>
        @endforeach
    </div>

    <div class="mt-4 space-y-3" x-data="{ confirm: null }">
        @forelse ($enquiries as $enquiry)
            <article id="enquiry-{{ $enquiry->id }}" class="panel-flat p-5 sm:p-6 scroll-mt-24">
                <div class="flex flex-col lg:flex-row lg:items-start gap-5">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="pill {{ $enquiry->status->value }}">{{ $enquiry->status->label() }}</span>
                            <span class="font-mono text-xs muted" title="{{ $enquiry->created_at->toDayDateTimeString() }}">{{ $enquiry->created_at->diffForHumans() }}</span>
                        </div>
                        <h2 class="mt-3 font-display font-bold uppercase text-2xl leading-tight">{{ $enquiry->name }}@if ($enquiry->company)<span class="muted"> · {{ $enquiry->company }}</span>@endif</h2>
                        <p class="mt-1 text-sm font-semibold text-molten-500">{{ $enquiry->interest }}</p>
                        <p class="mt-3 whitespace-pre-line">{{ $enquiry->message }}</p>
                        <p class="mt-4 flex flex-wrap gap-x-6 gap-y-1 font-mono text-sm">
                            <a href="tel:{{ $enquiry->phone }}" class="hover:text-molten-500">☎ {{ $enquiry->phone }}</a>
                            @if ($enquiry->email)<a href="mailto:{{ $enquiry->email }}" class="hover:text-molten-500 break-all">✉ {{ $enquiry->email }}</a>@endif
                        </p>
                    </div>
                    <div class="flex lg:flex-col gap-2 lg:w-48 shrink-0">
                        <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="flex-1 lg:flex-none">
                            @csrf @method('PATCH')
                            <label class="sr-only" for="status-{{ $enquiry->id }}">Status</label>
                            <select id="status-{{ $enquiry->id }}" name="status" class="a-field" onchange="this.form.requestSubmit()">
                                @foreach (\App\Enums\EnquiryStatus::cases() as $case)
                                    <option value="{{ $case->value }}" @selected($enquiry->status === $case)>{{ $case->label() }}</option>
                                @endforeach
                            </select>
                            <noscript><button class="btn btn-ghost w-full mt-2">Save</button></noscript>
                        </form>
                        <a href="{{ route('admin.quotes.create', ['enquiry' => $enquiry->id]) }}" class="btn btn-molten">Create quote</a>
                        @if ($enquiry->replyUrl())
                            <a href="{{ $enquiry->replyUrl() }}" target="_blank" rel="noopener" class="btn btn-ghost">WhatsApp ↗</a>
                        @endif
                        <button type="button" class="btn btn-ghost hover:text-red-500!" @click="confirm = {{ $enquiry->id }}">Delete</button>
                    </div>
                </div>

                {{-- Inline delete confirmation --}}
                <form x-show="confirm === {{ $enquiry->id }}" x-cloak method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}"
                      class="mt-5 pt-5 border-t line flex flex-wrap items-center gap-3">
                    @csrf @method('DELETE')
                    <p class="flex-1 font-semibold" style="color:var(--danger)">Delete this enquiry permanently?</p>
                    <button type="button" class="btn btn-ghost" @click="confirm = null">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </article>
        @empty
            <div class="panel py-20 text-center">
                <svg class="w-10 h-10 mx-auto muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M4 4h16v16H4z"/><path d="M4 7l8 6 8-6"/></svg>
                <p class="mt-4 font-display font-extrabold uppercase text-3xl">{{ $status ? 'Nothing here' : 'No enquiries yet' }}</p>
                <p class="mt-1 muted">{{ $status ? 'No enquiries with this status.' : 'Quote requests from the contact page will appear here.' }}</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $enquiries->links() }}</div>
</x-layouts.admin>
