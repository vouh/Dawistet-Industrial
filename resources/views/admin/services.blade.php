@php
    $rows = $services->map(fn ($s) => [
        'id' => $s->id,
        'title' => $s->title,
        'text' => $s->text,
        'points' => implode("\n", $s->points ?? []),
        'status' => $s->status,
        'image' => $s->image,
        'image_url' => $s->image_url,
        'update_url' => route('admin.services.update', $s),
        'destroy_url' => route('admin.services.destroy', $s),
    ])->keyBy('id');

    // After a failed save, reopen the drawer with the submitted values and errors.
    $reopen = $errors->service->any()
        ? ['record' => $rows[old('_record_id')] ?? null, 'old' => \Illuminate\Support\Arr::except(old(), ['_token', '_method', '_record_id'])]
        : null;
    $filtered = $filters['q'] || $filters['status'];
@endphp
<x-layouts.admin title="Services" section="Services">
    <div x-data="catalogPage(@js(['storeUrl' => route('admin.services.store'), 'reopen' => $reopen,
             'blank' => ['title' => '', 'text' => '', 'points' => '', 'status' => 'published'],
             'autoOpen' => $rows[request()->integer('edit')] ?? null, 'autoAdd' => request()->boolean('add'),
             'ids' => $services->pluck('id')->values(), 'bulkDestroyUrl' => route('admin.services.bulk-destroy'), 'itemLabel' => 'service']))"
         @keydown.escape.window="escape()">

        {{-- Row 1: compact stats + Add service in one strip --}}
        <div class="flex flex-col sm:flex-row gap-3 sm:items-stretch">
            <div class="flex-1 grid grid-cols-3 gap-px border line" style="background:var(--line)">
                <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Total</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $stats['total'] }}</p></div>
                <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Published</p><p class="font-display font-extrabold text-xl sm:text-3xl" style="color:var(--ok)">{{ $stats['published'] }}</p></div>
                <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Drafts</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $stats['total'] - $stats['published'] }}</p></div>
            </div>
            <button type="button" @click="open()" class="btn btn-primary cut shrink-0 px-7 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Add service
            </button>
        </div>

        {{-- Row 2: toolbar (filters live in the URL) --}}
        <form method="GET" action="{{ route('admin.services.index') }}" class="mt-3 flex flex-col sm:flex-row gap-3 sm:items-center" x-data="{ t: null }">
            <select name="status" class="a-field w-auto! sm:ml-auto" aria-label="Filter by status" onchange="this.form.requestSubmit()">
                <option value="">All statuses</option>
                <option value="published" @selected($filters['status'] === 'published')>Published</option>
                <option value="draft" @selected($filters['status'] === 'draft')>Drafts</option>
            </select>
            <noscript><button class="btn btn-ghost">Filter</button></noscript>
        </form>

        <div x-show="selected.length" x-cloak x-transition class="mt-4 panel-2 px-5 py-3 flex items-center gap-3">
            <p class="flex-1 font-semibold" x-text="selected.length === 1 ? '1 service selected' : `${selected.length} services selected`"></p>
            <button type="button" class="btn btn-ghost" @click="selected = []">Clear</button>
            <button type="button" class="btn btn-danger" @click="askBulkDelete()">Delete selected</button>
        </div>

        {{-- Table: in the order shown on the Services page --}}
        <div class="mt-4 panel overflow-hidden">
            <div class="hidden md:grid grid-cols-[40px_minmax(0,1fr)_110px_96px_130px_110px] gap-4 px-5 py-3 border-b line font-mono text-xs uppercase tracking-[0.2em] muted panel-2">
                <label class="inline-flex items-center justify-center" title="Select all">
                    <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" :checked="allSelected" @change="toggleAll()" aria-label="Select all services" />
                </label>
                <span>Service</span><span>Home page</span><span>Order</span><span>Status</span><span class="text-right">Actions</span>
            </div>
            @forelse ($services as $service)
                <div class="row grid grid-cols-1 md:grid-cols-[40px_minmax(0,1fr)_110px_96px_130px_110px] gap-x-4 gap-y-3 md:items-center px-4 sm:px-5 py-4 border-b line"
                     :class="selected.includes({{ $service->id }}) && 'panel-2'">
                    <label class="hidden md:inline-flex items-center justify-center">
                        <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" value="{{ $service->id }}" x-model.number="selected" aria-label="Select {{ $service->title }}" />
                    </label>
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <label class="md:hidden shrink-0 inline-flex items-center">
                            <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" value="{{ $service->id }}" x-model.number="selected" aria-label="Select {{ $service->title }}" />
                        </label>
                        <div class="w-12 h-12 sm:w-14 sm:h-14 shrink-0 overflow-hidden grid place-items-center font-display font-extrabold text-lg panel-2">
                            @if ($service->image_url)
                                <img src="{{ $service->image_url }}" alt="" class="w-full h-full object-cover" loading="lazy" onerror="this.replaceWith(document.createTextNode(@js(mb_strtoupper(mb_substr($service->title, 0, 2)))))" />
                            @else
                                {{ mb_strtoupper(mb_substr($service->title, 0, 2)) }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-display font-bold uppercase text-base sm:text-lg md:text-xl leading-tight line-clamp-2 md:truncate break-words">{{ $service->title }}</p>
                            <p class="text-sm muted truncate">{{ $service->summary ?: $service->text }}</p>
                        </div>
                    </div>
                    <span class="hidden md:block text-sm {{ $service->summary ? 'font-semibold' : 'muted' }}">{{ $service->summary ? 'Listed' : 'Not listed' }}</span>
                    @include('admin.partials.move-buttons', ['route' => route('admin.services.move', $service), 'name' => $service->title,
                        'first' => ! $filtered && $loop->first, 'last' => ! $filtered && $loop->last, 'class' => 'hidden md:flex'])
                    <form method="POST" action="{{ route('admin.services.toggle', $service) }}" class="hidden md:block">
                        @csrf @method('PATCH')
                        <button class="pill {{ $service->status }}" title="Click to {{ $service->isPublished() ? 'unpublish' : 'publish' }}">{{ $service->status }}</button>
                    </form>
                    <div class="flex items-center justify-between md:justify-end gap-2">
                        <form method="POST" action="{{ route('admin.services.toggle', $service) }}" class="md:hidden">
                            @csrf @method('PATCH')
                            <button class="pill {{ $service->status }}">{{ $service->isPublished() ? 'Live' : 'Draft' }}</button>
                        </form>
                        @include('admin.partials.move-buttons', ['route' => route('admin.services.move', $service), 'name' => $service->title,
                            'first' => ! $filtered && $loop->first, 'last' => ! $filtered && $loop->last, 'class' => 'flex md:hidden mr-auto'])
                        <button type="button" class="icon-btn w-11! h-11! md:w-9! md:h-9!" @click="open(@js($rows[$service->id]))" aria-label="Edit {{ $service->title }}" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>
                        </button>
                        <button type="button" class="icon-btn danger w-11! h-11! md:w-9! md:h-9!" @click="askDelete(@js($rows[$service->id]))" aria-label="Delete {{ $service->title }}" title="Delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center">
                    <svg class="w-10 h-10 mx-auto muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 00-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 005.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/></svg>
                    <p class="mt-4 font-display font-extrabold uppercase text-xl sm:text-3xl">No services found</p>
                    <p class="mt-1 muted">{{ $stats['total'] ? 'No services match your filters.' : 'Click “Add service” to get started.' }}</p>
                </div>
            @endforelse
        </div>

        <p class="mt-4 font-mono text-xs uppercase tracking-widest muted">Showing {{ $services->count() }} of {{ $stats['total'] }}</p>

        {{-- SERVICE DETAILS (centred card) --}}
        <div x-show="drawer" x-cloak x-transition.opacity class="overlay" @click="close()"></div>
        <aside x-show="drawer" x-cloak class="dialog-card" role="dialog" aria-modal="true" aria-labelledby="drawer-title"
               x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 scale-95"
               x-transition:leave="transition duration-150 ease-in" x-transition:leave-end="opacity-0 scale-95">
            <div class="brand-bar h-1.5"></div>
            <div class="flex items-center justify-between px-6 py-5 border-b line">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.3em] text-brand-400" x-text="editing ? `ID ${editing.id}` : 'New entry'"></p>
                    <h2 id="drawer-title" class="font-display font-extrabold uppercase text-xl sm:text-3xl leading-none mt-1" x-text="editing ? 'Edit service' : 'Add service'"></h2>
                </div>
                <button type="button" class="icon-btn" @click="close()" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <form id="service-form" method="POST" :action="action" enctype="multipart/form-data" class="flex-1 min-h-0 overflow-y-auto px-6 py-6 space-y-5">
                @csrf
                <input type="hidden" name="_method" value="PUT" :disabled="!editing" />
                <input type="hidden" name="_record_id" :value="editing?.id ?? ''" />
                <input type="hidden" name="remove_image" :value="removeImage ? 1 : 0" />

                @if ($errors->service->any())
                    <p class="text-sm font-semibold" style="color:var(--danger)" role="alert">Please fix the highlighted fields.</p>
                @endif

                @include('admin.partials.image-field', ['label' => 'Service photo', 'bag' => 'service'])

                <label class="block">
                    <span class="a-label">Service title *</span>
                    <input name="title" x-ref="name" x-model="form.title" class="a-field" required maxlength="160" placeholder="e.g. Boiler Installation" @error('title', 'service') aria-invalid="true" @enderror />
                    @error('title', 'service') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <label class="block">
                    <span class="a-label">Description *</span>
                    <textarea name="text" x-model="form.text" class="a-field min-h-[110px]" required maxlength="2000" placeholder="What the service covers…" @error('text', 'service') aria-invalid="true" @enderror></textarea>
                    @error('text', 'service') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <label class="block">
                    <span class="a-label">Key points</span>
                    <textarea name="points" x-model="form.points" class="a-field min-h-[90px]" maxlength="2000" placeholder="One per line, e.g.&#10;Firebox refractory lining&#10;Door seals with ceramic rope"></textarea>
                    <span class="block mt-1 text-xs muted">Shown as a bulleted list. One point per line.</span>
                    @error('points', 'service') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <label class="block">
                    <span class="a-label">Status</span>
                    <select name="status" x-model="form.status" class="a-field">
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </label>
            </form>

            <div class="px-6 py-4 border-t line flex gap-3">
                <button type="button" class="btn btn-ghost flex-1" @click="close()">Cancel</button>
                <button type="submit" form="service-form" class="btn btn-primary flex-[2] cut" x-text="editing ? 'Save changes' : 'Add service'"></button>
            </div>
        </aside>

        {{-- DELETE MODAL (single or bulk) --}}
        <div x-show="confirm" x-cloak x-transition.opacity class="overlay" @click="confirm = null"></div>
        <div x-show="confirm" x-cloak x-transition class="modal panel p-7" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title">
            <p class="font-mono text-xs uppercase tracking-[0.3em]" style="color:var(--danger)">Destructive action</p>
            <h3 id="confirm-title" class="mt-2 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none"
                x-text="confirm?.bulk ? (selected.length === 1 ? 'Delete 1 service?' : `Delete ${selected.length} services?`) : 'Delete service?'"></h3>
            <p class="mt-3 muted"
               x-text="confirm?.bulk
                    ? 'Selected services will be removed from the public site.'
                    : (confirm && `“${confirm.title}” will be removed from the public site. To hide it for now, make it a draft instead.`)"></p>
            <form method="POST" :action="confirm?.bulk ? bulkDestroyUrl : confirm?.destroy_url" class="mt-6 flex gap-3">
                @csrf @method('DELETE')
                <template x-if="confirm?.bulk">
                    <div><template x-for="id in selected" :key="id"><input type="hidden" name="ids[]" :value="id" /></template></div>
                </template>
                <button type="button" class="btn btn-ghost flex-1" @click="confirm = null">Cancel</button>
                <button type="submit" class="btn btn-danger flex-1" x-ref="confirmYes">Delete</button>
            </form>
        </div>
    </div>
</x-layouts.admin>
