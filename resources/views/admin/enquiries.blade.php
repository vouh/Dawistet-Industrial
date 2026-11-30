@php
    $rows = $enquiries->map(fn ($e) => [
        'id' => $e->id,
        'name' => $e->name,
        'company' => $e->company,
        'phone' => $e->phone,
        'email' => $e->email,
        'interest' => $e->interest,
        'message' => $e->message,
        'status' => $e->status->value,
        'status_label' => $e->status->label(),
        'received' => $e->created_at->format('j M Y, g:i a'),
        'whatsapp' => $e->replyUrl(),
        'update_url' => route('admin.enquiries.update', $e),
        'reply_url' => route('admin.enquiries.reply', $e),
        'subject' => "Re: your enquiry about {$e->interest}",
        'replies' => $e->replies->map(fn ($r) => [
            'subject' => $r->subject,
            'body' => $r->body,
            'sent' => $r->created_at->format('j M Y, g:i a'),
            'by' => $r->user?->name,
        ])->all(),
        'destroy_url' => route('admin.enquiries.destroy', $e),
    ])->keyBy('id');

    // After a failed send, reopen the reply form with what was typed.
    $reopen = $errors->reply->any() ? $rows[(int) old('_enquiry_id')] ?? null : null;
@endphp
<x-layouts.admin title="Enquiries" section="Enquiries">
    <div x-data="{ view: @js($reopen), replying: @js((bool) $reopen), confirm: null, selected: [], ids: @js($rows->keys()),
                   get allSelected() { return this.ids.length && this.selected.length === this.ids.length },
                   toggleAll() { this.selected = this.allSelected ? [] : [...this.ids] } }"
         x-effect="if (!view) replying = false"
         @keydown.escape.window="confirm ? confirm = null : (view = null)">

    {{-- Row 1: KPI cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-px border line" style="background:var(--line)">
        <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Total enquiries</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $counts->sum() }}</p></div>
        <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">This month</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $thisMonth }}</p></div>
        <div class="col-span-2 lg:col-span-1 px-4 py-3 bg-brand-600 text-white"><p class="font-mono text-xs uppercase tracking-widest">New · not yet contacted</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $counts['new'] ?? 0 }}</p></div>
    </div>

    {{-- Row 2: search + status dropdown --}}
    <form method="GET" class="mt-3 flex flex-col sm:flex-row gap-3">
        <label class="relative flex-1">
            <span class="sr-only">Search enquiries</span>
            <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <input name="q" value="{{ $q }}" type="search" class="a-field pl-10!" placeholder="Search name, phone, email or product…" />
        </label>
        <select name="status" class="a-field sm:w-64!" aria-label="Filter by status" onchange="this.form.requestSubmit()">
            <option value="">All statuses · {{ $counts->sum() }}</option>
            @foreach (\App\Enums\EnquiryStatus::cases() as $case)
                <option value="{{ $case->value }}" @selected($status === $case)>{{ $case->label() }} · {{ $counts[$case->value] ?? 0 }}</option>
            @endforeach
        </select>
        <noscript><button class="btn btn-ghost">Filter</button></noscript>
    </form>

    {{-- Bulk actions --}}
    <div x-show="selected.length" x-cloak x-transition class="mt-4 panel-2 px-5 py-3 flex items-center gap-3">
        <p class="flex-1 font-semibold" x-text="selected.length === 1 ? '1 enquiry selected' : `${selected.length} enquiries selected`"></p>
        <button type="button" class="btn btn-ghost" @click="selected = []">Clear</button>
        <button type="button" class="btn btn-danger" @click="confirm = { bulk: true }">Delete selected</button>
    </div>

    <div class="mt-4 panel overflow-hidden">
        <div class="hidden md:grid grid-cols-[24px_minmax(0,1fr)_minmax(0,1fr)_120px_120px_128px] gap-4 items-center px-5 py-3 border-b line font-mono text-xs uppercase tracking-[0.2em] muted panel-2">
            <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" :checked="allSelected" @change="toggleAll()" aria-label="Select all enquiries on this page" @disabled($enquiries->isEmpty()) />
            <span>Customer</span><span>Interested in</span><span>Received</span><span>Status</span><span class="text-right">Actions</span>
        </div>
        @forelse ($enquiries as $enquiry)
            <div class="row grid grid-cols-[24px_1fr_auto] md:grid-cols-[24px_minmax(0,1fr)_minmax(0,1fr)_120px_120px_128px] gap-x-4 gap-y-1 items-center px-5 py-4 border-b line cursor-pointer"
                 :class="selected.includes({{ $enquiry->id }}) && 'panel-2'" @click="view = @js($rows[$enquiry->id])">
                <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" value="{{ $enquiry->id }}" x-model.number="selected" @click.stop aria-label="Select enquiry from {{ $enquiry->name }}" />
                <span class="min-w-0">
                    <span class="block truncate"><span class="font-semibold">{{ $enquiry->name }}</span>@if ($enquiry->company)<span class="muted"> · {{ $enquiry->company }}</span>@endif</span>
                    <span class="block truncate text-sm muted">{{ $enquiry->message }}</span>
                </span>
                <span class="md:hidden text-right"><span class="pill {{ $enquiry->status->value }}">{{ $enquiry->status->label() }}</span></span>
                <span class="col-start-2 md:col-start-auto min-w-0 truncate text-sm font-semibold text-brand-400">{{ $enquiry->interest }}</span>
                <span class="hidden md:block font-mono text-sm muted" title="{{ $enquiry->created_at->toDayDateTimeString() }}">{{ $enquiry->created_at->diffForHumans(short: true) }}</span>
                <span class="hidden md:block"><span class="pill {{ $enquiry->status->value }}">{{ $enquiry->status->label() }}</span></span>
                <div class="col-start-3 row-start-2 md:col-start-auto md:row-start-auto flex items-center justify-end gap-2" @click.stop>
                    <button type="button" class="icon-btn w-9! h-9!" @click="view = @js($rows[$enquiry->id])" aria-label="View enquiry from {{ $enquiry->name }}" title="View">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                    @if ($enquiry->replyUrl())
                        <a href="{{ $enquiry->replyUrl() }}" target="_blank" rel="noopener" class="icon-btn w-9! h-9!" aria-label="WhatsApp {{ $enquiry->name }}" title="WhatsApp">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 20l1.3-3.9A8 8 0 1112 20a8 8 0 01-3.9-1z"/></svg>
                        </a>
                    @endif
                    <button type="button" class="icon-btn danger w-9! h-9!" @click="confirm = @js($rows[$enquiry->id])" aria-label="Delete enquiry from {{ $enquiry->name }}" title="Delete">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="py-20 text-center">
                <p class="font-display font-extrabold uppercase text-xl sm:text-3xl">No enquiries {{ $status || $q ? 'found' : 'yet' }}</p>
                <p class="mt-1 muted">{{ $status || $q ? 'Try a different search or status.' : 'Quote requests from the contact page will appear here.' }}</p>
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $enquiries->links() }}</div>

    {{-- ENQUIRY DETAILS --}}
    <div x-show="view" x-cloak x-transition.opacity class="overlay" @click="view = null"></div>
    <aside x-show="view" x-cloak class="dialog-card" role="dialog" aria-modal="true" aria-labelledby="enquiry-title"
           x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 scale-95"
           x-transition:leave="transition duration-150 ease-in" x-transition:leave-end="opacity-0 scale-95">
        <template x-if="view">
            <div class="flex flex-col min-h-0">
                <div class="brand-bar h-1.5"></div>
                <div class="flex items-start justify-between gap-4 px-6 py-5 border-b line">
                    <div class="min-w-0">
                        <p class="font-mono text-xs uppercase tracking-[0.3em] text-brand-400" x-text="view.received"></p>
                        <h2 id="enquiry-title" class="font-display font-extrabold uppercase text-xl sm:text-3xl leading-none mt-1 break-words" x-text="view.name"></h2>
                        <div class="mt-3"><span class="pill" :class="view.status" x-text="view.status_label"></span></div>
                    </div>
                    <button type="button" class="icon-btn shrink-0" @click="view = null" aria-label="Close">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>

                <div class="flex-1 min-h-0 overflow-y-auto px-6 py-5 space-y-6">
                    <dl class="grid grid-cols-[100px_1fr] gap-x-4 gap-y-2 text-sm">
                        <template x-if="view.company"><dt class="muted">Company</dt></template><template x-if="view.company"><dd x-text="view.company"></dd></template>
                        <dt class="muted">Phone</dt><dd><a :href="'tel:' + view.phone" class="hover:text-brand-400 font-mono" x-text="view.phone"></a></dd>
                        <template x-if="view.email"><dt class="muted">Email</dt></template><template x-if="view.email"><dd class="break-all"><a :href="'mailto:' + view.email" class="hover:text-brand-400" x-text="view.email"></a></dd></template>
                        <dt class="muted">Interested in</dt><dd class="font-semibold text-brand-400" x-text="view.interest"></dd>
                    </dl>

                    <div>
                        <p class="a-label">Message</p>
                        <p class="text-sm whitespace-pre-line panel-2 p-3" x-text="view.message"></p>
                    </div>

                    {{-- Reply form --}}
                    <form x-show="replying" method="POST" :action="view.reply_url" class="space-y-3 panel-2 p-4" x-data="{ sending: false }" @submit="sending = true"
                          x-init="$watch('view', (v, old) => { if (v?.id !== old?.id) $refs.replyBody.value = '' })">
                        @csrf
                        <input type="hidden" name="_enquiry_id" :value="view.id" />
                        <p class="text-sm">To <strong x-text="view.email"></strong></p>
                        <label class="block">
                            <span class="a-label">Subject</span>
                            <input class="a-field" name="subject" required maxlength="150" :value="@js($reopen ? old('subject') : null) ?? view.subject" />
                        </label>
                        <label class="block">
                            <span class="a-label">Message</span>
                            <textarea class="a-field min-h-[160px]" name="body" required maxlength="5000" x-ref="replyBody" x-effect="replying && $nextTick(() => $refs.replyBody?.focus())" placeholder="Type your reply…">{{ $reopen ? old('body') : '' }}</textarea>
                        </label>
                        @if ($errors->reply->any())
                            <p class="a-error" role="alert">{{ $errors->reply->first() }}</p>
                        @endif
                        <div class="flex gap-2">
                            <button type="button" class="btn btn-ghost flex-1" @click="replying = false">Cancel</button>
                            <button type="submit" class="btn btn-primary cut flex-[2]" :disabled="sending" x-text="sending ? 'Sending…' : 'Send reply'">Send reply</button>
                        </div>
                    </form>

                    {{-- Replies already sent --}}
                    <div x-show="view.replies.length">
                        <p class="a-label" x-text="view.replies.length === 1 ? '1 reply sent' : `${view.replies.length} replies sent`"></p>
                        <div class="space-y-2">
                            <template x-for="r in view.replies">
                                <div class="border line p-3 text-sm">
                                    <p class="font-mono text-xs muted" x-text="r.sent + (r.by ? ' · ' + r.by : '')"></p>
                                    <p class="mt-1 font-semibold" x-text="r.subject"></p>
                                    <p class="mt-1 whitespace-pre-line" x-text="r.body"></p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <form method="POST" :action="view.update_url">
                        @csrf @method('PATCH')
                        <label for="enquiry-status" class="a-label">Status</label>
                        <select id="enquiry-status" name="status" class="a-field" onchange="this.form.requestSubmit()">
                            @foreach (\App\Enums\EnquiryStatus::cases() as $case)
                                <option value="{{ $case->value }}" :selected="view.status === @js($case->value)">{{ $case->label() }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="flex flex-wrap gap-2 px-6 py-4 border-t line">
                    <button x-show="view.email && !replying" type="button" class="btn btn-primary cut flex-1" @click="replying = true">Reply</button>
                    <a x-show="view.whatsapp" :href="view.whatsapp" target="_blank" rel="noopener" class="btn btn-ghost" :class="!view.email && 'flex-1'">WhatsApp ↗</a>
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
            x-text="confirm?.bulk ? (selected.length === 1 ? 'Delete 1 enquiry?' : `Delete ${selected.length} enquiries?`) : `Delete enquiry from ${confirm?.name}?`"></h3>
        <form method="POST" :action="confirm?.bulk ? @js(route('admin.enquiries.bulk-destroy')) : confirm?.destroy_url" class="mt-6 flex gap-3">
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
