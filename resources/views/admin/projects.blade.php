@php
    $rows = $projects->map(fn ($p) => [
        'id' => $p->id,
        'title' => $p->title,
        'tag' => $p->tag,
        'text' => $p->text,
        'size' => $p->size ?? '',
        'status' => $p->status,
        'image' => $p->image,
        'image_url' => $p->image_url,
        'update_url' => route('admin.projects.update', $p),
        'destroy_url' => route('admin.projects.destroy', $p),
    ])->keyBy('id');

    // After a failed save, reopen the drawer with the submitted values and errors.
    $reopen = $errors->project->any()
        ? ['record' => $rows[old('_record_id')] ?? null, 'old' => \Illuminate\Support\Arr::except(old(), ['_token', '_method', '_record_id'])]
        : null;
    $filtered = $filters['q'] || $filters['status'];
@endphp
<x-layouts.admin title="Projects" section="Projects">
    <div x-data="catalogPage(@js(['storeUrl' => route('admin.projects.store'), 'reopen' => $reopen,
             'blank' => ['title' => '', 'tag' => '', 'text' => '', 'size' => '', 'status' => 'published'],
             'autoOpen' => $rows[request()->integer('edit')] ?? null, 'autoAdd' => request()->boolean('add'),
             'ids' => $projects->pluck('id')->values(), 'bulkDestroyUrl' => route('admin.projects.bulk-destroy'), 'itemLabel' => 'project']))"
         @keydown.escape.window="escape()">

        {{-- Row 1: compact stats + Add project in one strip --}}
        <div class="flex flex-col sm:flex-row gap-3 sm:items-stretch">
            <div class="flex-1 grid grid-cols-3 gap-px border line" style="background:var(--line)">
                <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Total</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $stats['total'] }}</p></div>
                <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Published</p><p class="font-display font-extrabold text-xl sm:text-3xl" style="color:var(--ok)">{{ $stats['published'] }}</p></div>
                <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Drafts</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $stats['total'] - $stats['published'] }}</p></div>
            </div>
            <button type="button" @click="open()" class="btn btn-primary cut shrink-0 px-7 text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Add project
            </button>
        </div>

        {{-- Row 2: toolbar (filters live in the URL) --}}
        <form method="GET" action="{{ route('admin.projects.index') }}" class="mt-3 flex flex-col sm:flex-row gap-3 sm:items-center" x-data="{ t: null }">
            <select name="status" class="a-field w-auto! sm:ml-auto" aria-label="Filter by status" onchange="this.form.requestSubmit()">
                <option value="">All statuses</option>
                <option value="published" @selected($filters['status'] === 'published')>Published</option>
                <option value="draft" @selected($filters['status'] === 'draft')>Drafts</option>
            </select>
            <noscript><button class="btn btn-ghost">Filter</button></noscript>
        </form>

        <div x-show="selected.length" x-cloak x-transition class="mt-4 panel-2 px-5 py-3 flex items-center gap-3">
            <p class="flex-1 font-semibold" x-text="selected.length === 1 ? '1 project selected' : `${selected.length} projects selected`"></p>
            <button type="button" class="btn btn-ghost" @click="selected = []">Clear</button>
            <button type="button" class="btn btn-danger" @click="askBulkDelete()">Delete selected</button>
        </div>

        {{-- Table: in the order shown in the Projects gallery --}}
        <div class="mt-4 panel overflow-hidden">
            <div class="hidden md:grid grid-cols-[40px_minmax(0,1fr)_110px_96px_130px_128px] gap-4 px-5 py-3 border-b line font-mono text-xs uppercase tracking-[0.2em] muted panel-2">
                <label class="inline-flex items-center justify-center" title="Select all">
                    <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" :checked="allSelected" @change="toggleAll()" aria-label="Select all projects" />
                </label>
                <span>Project</span><span>Card size</span><span>Order</span><span>Status</span><span class="text-right">Actions</span>
            </div>
            @forelse ($projects as $project)
                <div class="row grid grid-cols-1 md:grid-cols-[40px_minmax(0,1fr)_110px_96px_130px_128px] gap-x-4 gap-y-3 md:items-center px-4 sm:px-5 py-4 border-b line"
                     :class="selected.includes({{ $project->id }}) && 'panel-2'">
                    <label class="hidden md:inline-flex items-center justify-center">
                        <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" value="{{ $project->id }}" x-model.number="selected" aria-label="Select {{ $project->title }}" />
                    </label>
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <label class="md:hidden shrink-0 inline-flex items-center">
                            <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" value="{{ $project->id }}" x-model.number="selected" aria-label="Select {{ $project->title }}" />
                        </label>
                        <div class="w-12 h-12 sm:w-14 sm:h-14 shrink-0 overflow-hidden grid place-items-center font-display font-extrabold text-lg panel-2">
                            @if ($project->image_url)
                                <img src="{{ $project->image_url }}" alt="" class="w-full h-full object-cover" loading="lazy" onerror="this.replaceWith(document.createTextNode(@js(mb_strtoupper(mb_substr($project->title, 0, 2)))))" />
                            @else
                                {{ mb_strtoupper(mb_substr($project->title, 0, 2)) }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-display font-bold uppercase text-base sm:text-lg md:text-xl leading-tight line-clamp-2 md:truncate break-words">{{ $project->title }}</p>
                            <p class="text-sm muted truncate"><span class="text-brand-400 font-semibold">{{ $project->tag }}</span>@if ($project->text) · {{ $project->text }}@endif</p>
                        </div>
                    </div>
                    <span class="hidden md:block text-sm {{ $project->size ? '' : 'muted' }}">{{ $project->size ? Str::before($sizes[$project->size] ?? $project->size, ' (') : 'Automatic' }}</span>
                    @include('admin.partials.move-buttons', ['route' => route('admin.projects.move', $project), 'name' => $project->title,
                        'first' => ! $filtered && $loop->first, 'last' => ! $filtered && $loop->last, 'class' => 'hidden md:flex'])
                    <form method="POST" action="{{ route('admin.projects.toggle', $project) }}" class="hidden md:block">
                        @csrf @method('PATCH')
                        <button class="pill {{ $project->status }}" title="Click to {{ $project->isPublished() ? 'unpublish' : 'publish' }}">{{ $project->status }}</button>
                    </form>
                    <div class="flex items-center justify-between md:justify-end gap-2">
                        <form method="POST" action="{{ route('admin.projects.toggle', $project) }}" class="md:hidden">
                            @csrf @method('PATCH')
                            <button class="pill {{ $project->status }}">{{ $project->isPublished() ? 'Live' : 'Draft' }}</button>
                        </form>
                        @include('admin.partials.move-buttons', ['route' => route('admin.projects.move', $project), 'name' => $project->title,
                            'first' => ! $filtered && $loop->first, 'last' => ! $filtered && $loop->last, 'class' => 'flex md:hidden mr-auto'])
                        @if ($project->isPublished())
                            <a href="{{ $project->url() }}" target="_blank" rel="noopener" class="icon-btn w-11! h-11! md:w-9! md:h-9!" aria-label="View {{ $project->title }} on the site" title="View on site">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 4h6v6M20 4l-9 9M18 14v6H4V6h6"/></svg>
                            </a>
                        @endif
                        <button type="button" class="icon-btn w-11! h-11! md:w-9! md:h-9!" @click="open(@js($rows[$project->id]))" aria-label="Edit {{ $project->title }}" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>
                        </button>
                        <button type="button" class="icon-btn danger w-11! h-11! md:w-9! md:h-9!" @click="askDelete(@js($rows[$project->id]))" aria-label="Delete {{ $project->title }}" title="Delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center">
                    <svg class="w-10 h-10 mx-auto muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                    <p class="mt-4 font-display font-extrabold uppercase text-xl sm:text-3xl">No projects found</p>
                    <p class="mt-1 muted">{{ $stats['total'] ? 'No projects match your filters.' : 'Click “Add project” to get started.' }}</p>
                </div>
            @endforelse
        </div>

        <p class="mt-4 font-mono text-xs uppercase tracking-widest muted">Showing {{ $projects->count() }} of {{ $stats['total'] }}</p>

        {{-- PROJECT DETAILS (centred card) --}}
        <div x-show="drawer" x-cloak x-transition.opacity class="overlay" @click="close()"></div>
        <aside x-show="drawer" x-cloak class="dialog-card" role="dialog" aria-modal="true" aria-labelledby="drawer-title"
               x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 scale-95"
               x-transition:leave="transition duration-150 ease-in" x-transition:leave-end="opacity-0 scale-95">
            <div class="brand-bar h-1.5"></div>
            <div class="flex items-center justify-between px-6 py-5 border-b line">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.3em] text-brand-400" x-text="editing ? `ID ${editing.id}` : 'New entry'"></p>
                    <h2 id="drawer-title" class="font-display font-extrabold uppercase text-xl sm:text-3xl leading-none mt-1" x-text="editing ? 'Edit project' : 'Add project'"></h2>
                </div>
                <button type="button" class="icon-btn" @click="close()" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <form id="project-form" method="POST" :action="action" enctype="multipart/form-data" class="flex-1 min-h-0 overflow-y-auto px-6 py-6 space-y-5">
                @csrf
                <input type="hidden" name="_method" value="PUT" :disabled="!editing" />
                <input type="hidden" name="_record_id" :value="editing?.id ?? ''" />
                <input type="hidden" name="remove_image" :value="removeImage ? 1 : 0" />

                @if ($errors->project->any())
                    <p class="text-sm font-semibold" style="color:var(--danger)" role="alert">Please fix the highlighted fields.</p>
                @endif

                @include('admin.partials.image-field', ['label' => 'Project photo', 'bag' => 'project'])

                <label class="block">
                    <span class="a-label">Project title *</span>
                    <input name="title" x-ref="name" x-model="form.title" class="a-field" required maxlength="160" placeholder="e.g. Brick Incinerator" @error('title', 'project') aria-invalid="true" @enderror />
                    @error('title', 'project') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <label class="block">
                    <span class="a-label">Tag *</span>
                    <input name="tag" x-model="form.tag" class="a-field" required maxlength="60" list="project-tags" placeholder="e.g. Incinerators" @error('tag', 'project') aria-invalid="true" @enderror />
                    <datalist id="project-tags">
                        @foreach ($projects->pluck('tag')->unique()->sort() as $tag)<option value="{{ $tag }}"></option>@endforeach
                    </datalist>
                    <span class="block mt-1 text-xs muted">The small label above the title, e.g. the kind of work.</span>
                    @error('tag', 'project') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <label class="block">
                    <span class="a-label">Caption</span>
                    <input name="text" x-model="form.text" class="a-field" maxlength="255" placeholder="Optional one-line description" />
                    <span class="block mt-1 text-xs muted">Shown on the public Projects list and on the project’s own page.</span>
                    @error('text', 'project') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <div class="grid grid-cols-2 gap-4">
                    <label class="block">
                        <span class="a-label">Card size (optional)</span>
                        <select name="size" x-model="form.size" class="a-field">
                            <option value="">Automatic</option>
                            @foreach ($sizes as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        <span class="block mt-1 text-xs muted">Wide and Feature cards span two columns with the text beside the photo. Leave on Automatic to fit the layout.</span>
                        @error('size', 'project') <p class="a-error">{{ $message }}</p> @enderror
                    </label>
                    <label class="block">
                        <span class="a-label">Status</span>
                        <select name="status" x-model="form.status" class="a-field">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </label>
                </div>
            </form>

            <div class="px-6 py-4 border-t line flex gap-3">
                <button type="button" class="btn btn-ghost flex-1" @click="close()">Cancel</button>
                <button type="submit" form="project-form" class="btn btn-primary flex-[2] cut" x-text="editing ? 'Save changes' : 'Add project'"></button>
            </div>
        </aside>

        {{-- DELETE MODAL (single or bulk) --}}
        <div x-show="confirm" x-cloak x-transition.opacity class="overlay" @click="confirm = null"></div>
        <div x-show="confirm" x-cloak x-transition class="modal panel p-7" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title">
            <p class="font-mono text-xs uppercase tracking-[0.3em]" style="color:var(--danger)">Destructive action</p>
            <h3 id="confirm-title" class="mt-2 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none"
                x-text="confirm?.bulk ? (selected.length === 1 ? 'Delete 1 project?' : `Delete ${selected.length} projects?`) : 'Delete project?'"></h3>
            <p class="mt-3 muted"
               x-text="confirm?.bulk
                    ? 'Selected projects will be removed from the public site.'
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
