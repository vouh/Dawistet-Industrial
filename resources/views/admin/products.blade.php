@php
    $rows = $products->map(fn ($p) => [
        'id' => $p->id,
        'name' => $p->name,
        'category' => $p->category?->slug,
        'spec' => $p->spec,
        'description' => $p->description,
        'uses' => $p->uses,
        'price' => $p->price,
        'status' => $p->status,
        'is_hot' => $p->is_hot,
        'image' => $p->image,
        'image_url' => $p->image_url,
        'update_url' => route('admin.products.update', $p),
        'destroy_url' => route('admin.products.destroy', $p),
    ])->keyBy('id');

    // After a failed save, reopen the drawer with the submitted values and errors.
    $reopen = $errors->product->any()
        ? ['record' => $rows[old('_product_id')] ?? null, 'old' => \Illuminate\Support\Arr::except(old(), ['_token', '_method', '_product_id'])]
        : null;
    $filterUrl = fn (array $change) => route('admin.products.index', array_filter([...$filters, ...$change]));
@endphp
<x-layouts.admin title="Products" section="Products">
    <div x-data="catalogPage(@js(['storeUrl' => route('admin.products.store'), 'reopen' => $reopen,
             'blank' => ['name' => '', 'category' => $filters['category'] ?? $categories->first()?->slug ?? '', 'spec' => '', 'description' => '', 'uses' => '', 'price' => '', 'status' => 'published', 'is_hot' => false],
             'autoOpen' => $rows[request()->integer('edit')] ?? null, 'autoAdd' => request()->boolean('add'),
             'ids' => $products->pluck('id')->values(), 'bulkDestroyUrl' => route('admin.products.bulk-destroy'), 'itemLabel' => 'product']))"
         @keydown.escape.window="escape()">

        {{-- Row 1: compact stats + Add product in one strip --}}
        <div class="flex flex-col sm:flex-row gap-3 sm:items-stretch">
            <div class="flex-1 grid grid-cols-3 gap-px border line" style="background:var(--line)">
                <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Total</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $stats['total'] }}</p></div>
                <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Published</p><p class="font-display font-extrabold text-xl sm:text-3xl" style="color:var(--ok)">{{ $stats['published'] }}</p></div>
                <div class="px-4 py-3" style="background:var(--panel)"><p class="font-mono text-xs uppercase tracking-widest muted">Drafts</p><p class="font-display font-extrabold text-xl sm:text-3xl">{{ $stats['total'] - $stats['published'] }}</p></div>
            </div>
            <div class="flex gap-3 shrink-0" x-data="{ importing: @js($errors->import->any()), file: '' }" @keydown.escape.window="importing = false">
                <button type="button" @click="importing = true" class="btn btn-ghost flex-1 sm:flex-none px-5 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 16v4h16v-4"/></svg>
                    Import CSV
                </button>
                <button type="button" @click="open()" class="btn btn-primary cut flex-1 sm:flex-none px-7 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                    Add product
                </button>

                {{-- BULK IMPORT --}}
                <div x-show="importing" x-cloak x-transition.opacity class="overlay" @click="importing = false"></div>
                <aside x-show="importing" x-cloak class="dialog-card" role="dialog" aria-modal="true" aria-labelledby="import-title"
                       x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 scale-95"
                       x-transition:leave="transition duration-150 ease-in" x-transition:leave-end="opacity-0 scale-95">
                    <div class="brand-bar h-1.5"></div>
                    <div class="flex items-center justify-between px-6 py-5 border-b line">
                        <h2 id="import-title" class="font-display font-extrabold uppercase text-xl sm:text-3xl leading-none">Import products</h2>
                        <button type="button" class="icon-btn" @click="importing = false" aria-label="Close">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('admin.products.import') }}" enctype="multipart/form-data" class="flex-1 min-h-0 overflow-y-auto px-6 py-6 space-y-5"
                          x-data="{ busy: false }" @submit="busy = true">
                        @csrf
                        <ol class="space-y-4 text-sm">
                            <li class="flex gap-3">
                                <span class="w-6 h-6 shrink-0 grid place-items-center bg-brand-600 text-white font-mono text-xs">1</span>
                                <div class="flex-1 min-w-0">
                                    <p>Download the template and fill in one product per row. Text only; add images afterwards.</p>
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        <a href="{{ route('admin.products.import.template') }}" class="btn btn-ghost text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v12M7 11l5 5 5-5M4 20h16"/></svg>
                                            Download template (CSV)
                                        </a>
                                        <a href="{{ route('admin.products.import.guide') }}" class="btn btn-ghost text-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h9l5 5v15H6z"/><path d="M14 2v6h6M9 13h8M9 17h6"/></svg>
                                            How to fill it in (PDF)
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span class="w-6 h-6 shrink-0 grid place-items-center bg-brand-600 text-white font-mono text-xs">2</span>
                                <div class="flex-1 min-w-0">
                                    <p>Save it as CSV and upload it here.</p>
                                    <label class="mt-2 flex items-center gap-3 p-4 border border-dashed line cursor-pointer hover:border-[var(--brand)]">
                                        <svg class="w-6 h-6 shrink-0 muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M7 9l5-5 5 5M4 16v4h16v-4"/></svg>
                                        <span class="min-w-0 truncate" :class="file ? 'font-semibold' : 'muted'" x-text="file || 'Choose a .csv file (1 MB max)'">Choose a .csv file (1 MB max)</span>
                                        <input type="file" name="file" accept=".csv,text/csv" required class="sr-only" @change="file = $event.target.files[0]?.name ?? ''" />
                                    </label>
                                </div>
                            </li>
                        </ol>

                        @if ($errors->import->any())
                            <div class="p-4 border text-sm" style="border-color:var(--danger)" role="alert">
                                <p class="font-semibold" style="color:var(--danger)">Nothing was imported. Fix these and upload the file again:</p>
                                <ul class="mt-2 space-y-1 list-disc pl-5 max-h-48 overflow-y-auto">
                                    @foreach (array_slice($errors->import->all(), 0, 30) as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                @if (count($errors->import->all()) > 30)
                                    <p class="mt-2 muted">…and {{ count($errors->import->all()) - 30 }} more.</p>
                                @endif
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary cut w-full py-4" :disabled="busy || !file" x-text="busy ? 'Importing…' : 'Import products'">Import products</button>
                    </form>
                </aside>
            </div>
        </div>

        @if (session('import_skipped'))
            <details class="mt-3 panel-2 px-5 py-3 text-sm">
                <summary class="cursor-pointer font-semibold">{{ count(session('import_skipped')) }} {{ Str::plural('product', count(session('import_skipped'))) }} skipped because they already exist</summary>
                <ul class="mt-2 list-disc pl-5 muted">
                    @foreach (session('import_skipped') as $line)<li>{{ $line }}</li>@endforeach
                </ul>
            </details>
        @endif

        {{-- Row 2: toolbar (filters live in the URL) --}}
        <form method="GET" action="{{ route('admin.products.index') }}" class="mt-3 flex flex-col xl:flex-row gap-3 xl:items-center"
              x-data="{ t: null }">
            @if ($filters['category'])<input type="hidden" name="category" value="{{ $filters['category'] }}" />@endif
            <nav class="flex gap-2 overflow-x-auto pb-1 xl:pb-0" aria-label="Category">
                <a href="{{ $filterUrl(['category' => null]) }}" class="chip" aria-current="{{ $filters['category'] ? 'false' : 'true' }}">All</a>
                @foreach ($categories as $category)
                    <a href="{{ $filterUrl(['category' => $category->slug]) }}" class="chip" aria-current="{{ $filters['category'] === $category->slug ? 'true' : 'false' }}">{{ $category->name }}</a>
                @endforeach
            </nav>
            <select name="status" class="a-field w-auto! xl:ml-auto" aria-label="Filter by status" onchange="this.form.requestSubmit()">
                <option value="">All statuses</option>
                <option value="published" @selected($filters['status'] === 'published')>Published</option>
                <option value="draft" @selected($filters['status'] === 'draft')>Drafts</option>
            </select>
            <noscript><button class="btn btn-ghost">Filter</button></noscript>
        </form>

        <div x-show="selected.length" x-cloak x-transition class="mt-4 panel-2 px-5 py-3 flex items-center gap-3">
            <p class="flex-1 font-semibold" x-text="selected.length === 1 ? '1 product selected' : `${selected.length} products selected`"></p>
            <button type="button" class="btn btn-ghost" @click="selected = []">Clear</button>
            <button type="button" class="btn btn-danger" @click="askBulkDelete()">Delete selected</button>
        </div>

        {{-- Table --}}
        <div class="mt-4 panel overflow-hidden">
            <div class="hidden md:grid grid-cols-[40px_minmax(0,1fr)_170px_150px_130px_110px] gap-4 px-5 py-3 border-b line font-mono text-xs uppercase tracking-[0.2em] muted panel-2">
                <label class="inline-flex items-center justify-center" title="Select all">
                    <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" :checked="allSelected" @change="toggleAll()" aria-label="Select all products" />
                </label>
                <span>Product</span><span>Category</span><span>Price</span><span>Status</span><span class="text-right">Actions</span>
            </div>
            @forelse ($products as $product)
                {{-- Phones: name gets the full width, status and actions sit on their own line below. --}}
                <div class="row grid grid-cols-1 md:grid-cols-[40px_minmax(0,1fr)_170px_150px_130px_110px] gap-x-4 gap-y-3 md:items-center px-4 sm:px-5 py-4 border-b line"
                     :class="selected.includes({{ $product->id }}) && 'panel-2'">
                    <label class="hidden md:inline-flex items-center justify-center">
                        <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" value="{{ $product->id }}" x-model.number="selected" aria-label="Select {{ $product->name }}" />
                    </label>
                    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
                        <label class="md:hidden shrink-0 inline-flex items-center">
                            <input type="checkbox" class="w-4 h-4 accent-[#cc4a0b]" value="{{ $product->id }}" x-model.number="selected" aria-label="Select {{ $product->name }}" />
                        </label>
                        <div class="w-12 h-12 sm:w-14 sm:h-14 shrink-0 overflow-hidden grid place-items-center font-display font-extrabold text-lg panel-2">
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" alt="" class="w-full h-full object-cover" loading="lazy" onerror="this.replaceWith(document.createTextNode(@js(mb_strtoupper(mb_substr($product->name, 0, 2)))))" />
                            @else
                                {{ mb_strtoupper(mb_substr($product->name, 0, 2)) }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-display font-bold uppercase text-base sm:text-lg md:text-xl leading-tight line-clamp-2 md:truncate break-words">{{ $product->name }}</p>
                            <p class="text-sm muted truncate">@if ($product->spec)<span @class(['text-brand-400 font-semibold' => $product->is_hot])>{{ $product->spec }}</span> · @endif{{ $product->uses ?: $product->description }}</p>
                        </div>
                    </div>
                    <span class="hidden md:block text-sm font-semibold">{{ $product->category?->name }}</span>
                    <span class="hidden md:block font-mono text-sm">{!! $product->price_label ? e($product->price_label) : '<span class="muted">—</span>' !!}</span>
                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="hidden md:block">
                        @csrf @method('PATCH')
                        <button class="pill {{ $product->status }}" title="Click to {{ $product->isPublished() ? 'unpublish' : 'publish' }}">{{ $product->status }}</button>
                    </form>
                    <div class="flex items-center justify-between md:justify-end gap-2">
                        <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="md:hidden mr-auto">
                            @csrf @method('PATCH')
                            <button class="pill {{ $product->status }}">{{ $product->isPublished() ? 'Live' : 'Draft' }}</button>
                        </form>
                        <button type="button" class="icon-btn w-11! h-11! md:w-9! md:h-9!" @click="open(@js($rows[$product->id]))" aria-label="Edit {{ $product->name }}" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>
                        </button>
                        <button type="button" class="icon-btn danger w-11! h-11! md:w-9! md:h-9!" @click="askDelete(@js($rows[$product->id]))" aria-label="Delete {{ $product->name }}" title="Delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center">
                    <svg class="w-10 h-10 mx-auto muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/></svg>
                    <p class="mt-4 font-display font-extrabold uppercase text-xl sm:text-3xl">No products found</p>
                    <p class="mt-1 muted">{{ $stats['total'] ? 'No products match your filters.' : 'Click “Add product” to get started.' }}</p>
                </div>
            @endforelse
        </div>

        <p class="mt-4 font-mono text-xs uppercase tracking-widest muted">Showing {{ $products->count() }} of {{ $stats['total'] }}</p>

        {{-- PRODUCT DETAILS (centred card) --}}
        <div x-show="drawer" x-cloak x-transition.opacity class="overlay" @click="close()"></div>
        <aside x-show="drawer" x-cloak class="dialog-card" role="dialog" aria-modal="true" aria-labelledby="drawer-title"
               x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0 scale-95"
               x-transition:leave="transition duration-150 ease-in" x-transition:leave-end="opacity-0 scale-95">
            <div class="brand-bar h-1.5"></div>
            <div class="flex items-center justify-between px-6 py-5 border-b line">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.3em] text-brand-400" x-text="editing ? `ID ${editing.id}` : 'New entry'"></p>
                    <h2 id="drawer-title" class="font-display font-extrabold uppercase text-xl sm:text-3xl leading-none mt-1" x-text="editing ? 'Edit product' : 'Add product'"></h2>
                </div>
                <button type="button" class="icon-btn" @click="close()" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <form id="product-form" method="POST" :action="action" enctype="multipart/form-data" class="flex-1 min-h-0 overflow-y-auto px-6 py-6 space-y-5">
                @csrf
                <input type="hidden" name="_method" value="PUT" :disabled="!editing" />
                <input type="hidden" name="_product_id" :value="editing?.id ?? ''" />
                <input type="hidden" name="remove_image" :value="removeImage ? 1 : 0" />

                @if ($errors->product->any())
                    <p class="text-sm font-semibold" style="color:var(--danger)" role="alert">Please fix the highlighted fields.</p>
                @endif

                @include('admin.partials.image-field', ['label' => 'Product image', 'bag' => 'product'])

                <label class="block">
                    <span class="a-label">Product name *</span>
                    <input name="name" x-ref="name" x-model="form.name" class="a-field" required maxlength="160" placeholder="e.g. Ceramic Fibre Blanket 128kg/m³" @error('name', 'product') aria-invalid="true" @enderror />
                    @error('name', 'product') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <div class="grid grid-cols-2 gap-4">
                    <div class="block">
                        <span class="flex items-baseline justify-between gap-2">
                            <label for="product-category" class="a-label">Category *</label>
                            <a href="{{ route('admin.settings') }}#categories" class="text-xs muted hover:text-brand-400">Manage</a>
                        </span>
                        <select id="product-category" name="category" x-model="form.category" class="a-field" required @error('category', 'product') aria-invalid="true" @enderror>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @if ($categories->isEmpty())
                            <p class="a-error">Add a category in Settings first.</p>
                        @endif
                        @error('category', 'product') <p class="a-error">{{ $message }}</p> @enderror
                    </div>
                    <label class="block">
                        <span class="a-label">Spec badge</span>
                        <input name="spec" x-model="form.spec" class="a-field" maxlength="60" placeholder="e.g. 1600°C" />
                        @error('spec', 'product') <p class="a-error">{{ $message }}</p> @enderror
                    </label>
                </div>

                <label class="block">
                    <span class="a-label">Description *</span>
                    <textarea name="description" x-model="form.description" class="a-field min-h-[110px]" required maxlength="2000" placeholder="What it is and why it matters…" @error('description', 'product') aria-invalid="true" @enderror></textarea>
                    @error('description', 'product') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <label class="block">
                    <span class="a-label">Typical applications</span>
                    <input name="uses" x-model="form.uses" class="a-field" maxlength="255" placeholder="Furnaces · Kilns · Boilers" />
                </label>

                <div class="grid grid-cols-2 gap-4">
                    <label class="block">
                        <span class="a-label">Price (KES)</span>
                        <input name="price" x-model="form.price" type="number" min="0" max="{{ \App\Support\InputRules::MAX_AMOUNT }}" step="1" class="a-field" placeholder="Leave blank if no fixed price" />
                        @error('price', 'product') <p class="a-error">{{ $message }}</p> @enderror
                    </label>
                    <label class="block">
                        <span class="a-label">Status</span>
                        <select name="status" x-model="form.status" class="a-field">
                            <option value="published">Published</option>
                            <option value="draft">Draft</option>
                        </select>
                    </label>
                </div>

                <label class="flex items-center gap-3 p-4 border line cursor-pointer select-none">
                    <input type="checkbox" name="is_hot" value="1" x-model="form.is_hot" class="w-4 h-4 accent-[#cc4a0b]" />
                    <span><span class="font-semibold">High-temperature highlight</span><span class="block text-sm muted">Shows the spec badge in gold on the site.</span></span>
                </label>
            </form>

            <div class="px-6 py-4 border-t line flex gap-3">
                <button type="button" class="btn btn-ghost flex-1" @click="close()">Cancel</button>
                <button type="submit" form="product-form" class="btn btn-primary flex-[2] cut" x-text="editing ? 'Save changes' : 'Add product'"></button>
            </div>
        </aside>

        {{-- DELETE MODAL (single or bulk) --}}
        <div x-show="confirm" x-cloak x-transition.opacity class="overlay" @click="confirm = null"></div>
        <div x-show="confirm" x-cloak x-transition class="modal panel p-7" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title">
            <p class="font-mono text-xs uppercase tracking-[0.3em]" style="color:var(--danger)">Destructive action</p>
            <h3 id="confirm-title" class="mt-2 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none"
                x-text="confirm?.bulk ? (selected.length === 1 ? 'Delete 1 product?' : `Delete ${selected.length} products?`) : 'Delete product?'"></h3>
            <p class="mt-3 muted"
               x-text="confirm?.bulk
                    ? 'Selected products will be removed from the catalogue and the public site.'
                    : (confirm && `“${confirm.name}” will be removed from the catalogue and the public site.`)"></p>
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
