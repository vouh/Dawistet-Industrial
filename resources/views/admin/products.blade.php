@php
    $rows = $products->map(fn ($p) => [
        'id' => $p->id,
        'name' => $p->name,
        'category' => $p->category->value,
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
        ? ['product' => $rows[old('_product_id')] ?? null, 'old' => \Illuminate\Support\Arr::except(old(), ['_token', '_method', '_product_id'])]
        : null;
    $filterUrl = fn (array $change) => route('admin.products.index', array_filter([...$filters, ...$change]));
@endphp
<x-layouts.admin title="Products" section="Products">
    <div x-data="productsPage(@js(['storeUrl' => route('admin.products.store'), 'defaultCategory' => $filters['category'] ?? 'thermal', 'reopen' => $reopen]))"
         @keydown.escape.window="escape()">

        {{-- Title row --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-6">
            <div>
                <p class="font-mono text-xs uppercase tracking-[0.3em] text-molten-500">// Catalogue control</p>
                <h1 class="mt-2 font-display font-extrabold uppercase text-6xl sm:text-8xl leading-[.85]">Products<span class="text-molten-500">.</span></h1>
            </div>
            <button type="button" @click="open()" class="btn btn-molten cut px-7 py-4 text-sm self-start sm:self-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Add product
            </button>
        </div>

        {{-- Stats --}}
        <div class="mt-8 grid grid-cols-2 lg:grid-cols-4 gap-px border line" style="background:var(--line)">
            <div class="p-5" style="background:var(--panel)"><p class="font-mono text-[10px] uppercase tracking-widest muted">Total products</p><p class="font-display font-extrabold text-5xl mt-1">{{ $stats['total'] }}</p></div>
            <div class="p-5" style="background:var(--panel)"><p class="font-mono text-[10px] uppercase tracking-widest muted">Published</p><p class="font-display font-extrabold text-5xl mt-1" style="color:var(--ok)">{{ $stats['published'] }}</p></div>
            <div class="p-5" style="background:var(--panel)"><p class="font-mono text-[10px] uppercase tracking-widest muted">Drafts</p><p class="font-display font-extrabold text-5xl mt-1">{{ $stats['total'] - $stats['published'] }}</p></div>
            <div class="p-5 bg-molten-500 text-ink-950"><p class="font-mono text-[10px] uppercase tracking-widest">Peak rating listed</p><p class="font-display font-extrabold text-5xl mt-1">{{ $stats['peak'] ? $stats['peak'].'°C' : '—' }}</p></div>
        </div>

        {{-- Toolbar (filters live in the URL) --}}
        <form method="GET" action="{{ route('admin.products.index') }}" class="mt-6 flex flex-col xl:flex-row gap-3 xl:items-center"
              x-data="{ t: null }">
            @if ($filters['category'])<input type="hidden" name="category" value="{{ $filters['category'] }}" />@endif
            <label class="relative flex-1 max-w-md">
                <span class="sr-only">Search products</span>
                <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                <input name="q" value="{{ $filters['q'] }}" class="a-field pl-10!" type="search" placeholder="Search name, spec, application…"
                       @input="clearTimeout(t); t = setTimeout(() => $el.form.requestSubmit(), 450)" />
            </label>
            <nav class="flex gap-2 overflow-x-auto pb-1 xl:pb-0" aria-label="Category">
                <a href="{{ $filterUrl(['category' => null]) }}" class="chip" aria-current="{{ $filters['category'] ? 'false' : 'true' }}">All</a>
                @foreach ($categories as $category)
                    <a href="{{ $filterUrl(['category' => $category->value]) }}" class="chip" aria-current="{{ $filters['category'] === $category->value ? 'true' : 'false' }}">{{ $category->shortLabel() }}</a>
                @endforeach
            </nav>
            <select name="status" class="a-field w-auto! xl:ml-auto" aria-label="Filter by status" onchange="this.form.requestSubmit()">
                <option value="">All statuses</option>
                <option value="published" @selected($filters['status'] === 'published')>Published</option>
                <option value="draft" @selected($filters['status'] === 'draft')>Drafts</option>
            </select>
            <noscript><button class="btn btn-ghost">Filter</button></noscript>
        </form>

        {{-- Table --}}
        <div class="mt-4 panel overflow-hidden">
            <div class="hidden md:grid grid-cols-[minmax(0,1fr)_170px_150px_130px_110px] gap-4 px-5 py-3 border-b line font-mono text-[10px] uppercase tracking-[0.2em] muted panel-2">
                <span>Product</span><span>Category</span><span>Price</span><span>Status</span><span class="text-right">Actions</span>
            </div>
            @forelse ($products as $product)
                <div class="row grid grid-cols-[1fr_auto] md:grid-cols-[minmax(0,1fr)_170px_150px_130px_110px] gap-x-4 gap-y-3 items-center px-5 py-4 border-b line">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-14 h-14 shrink-0 overflow-hidden grid place-items-center font-display font-extrabold text-lg panel-2">
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" alt="" class="w-full h-full object-cover" loading="lazy" onerror="this.replaceWith(document.createTextNode(@js(mb_strtoupper(mb_substr($product->name, 0, 2)))))" />
                            @else
                                {{ mb_strtoupper(mb_substr($product->name, 0, 2)) }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="font-display font-bold uppercase text-xl leading-tight truncate">{{ $product->name }}</p>
                            <p class="text-sm muted truncate">@if ($product->spec)<span @class(['text-molten-500 font-semibold' => $product->is_hot])>{{ $product->spec }}</span> · @endif{{ $product->uses ?: $product->description }}</p>
                        </div>
                    </div>
                    <span class="hidden md:block text-sm font-semibold">{{ $product->category->label() }}</span>
                    <span class="hidden md:block font-mono text-sm">{!! $product->price_label ? e($product->price_label) : '<span class="muted">On request</span>' !!}</span>
                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="hidden md:block">
                        @csrf @method('PATCH')
                        <button class="pill {{ $product->status }}" title="Click to {{ $product->isPublished() ? 'unpublish' : 'publish' }}">{{ $product->status }}</button>
                    </form>
                    <div class="flex items-center justify-end gap-2">
                        <form method="POST" action="{{ route('admin.products.toggle', $product) }}" class="md:hidden">
                            @csrf @method('PATCH')
                            <button class="pill {{ $product->status }}">{{ $product->isPublished() ? 'Live' : 'Draft' }}</button>
                        </form>
                        <button type="button" class="icon-btn w-9! h-9!" @click="open(@js($rows[$product->id]))" aria-label="Edit {{ $product->name }}" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>
                        </button>
                        <button type="button" class="icon-btn danger w-9! h-9!" @click="askDelete(@js($rows[$product->id]))" aria-label="Delete {{ $product->name }}" title="Delete">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="py-20 text-center">
                    <svg class="w-10 h-10 mx-auto muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/></svg>
                    <p class="mt-4 font-display font-extrabold uppercase text-3xl">No products found</p>
                    <p class="mt-1 muted">{{ $stats['total'] ? 'No products match your filters.' : 'Click “Add product” to get started.' }}</p>
                </div>
            @endforelse
        </div>

        <p class="mt-4 font-mono text-[11px] uppercase tracking-widest muted">Showing {{ $products->count() }} of {{ $stats['total'] }}</p>

        {{-- EDITOR DRAWER --}}
        <div x-show="drawer" x-cloak x-transition.opacity class="overlay" @click="close()"></div>
        <aside x-show="drawer" x-cloak class="drawer" role="dialog" aria-modal="true" aria-labelledby="drawer-title"
               x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-full"
               x-transition:leave="transition duration-200 ease-in" x-transition:leave-end="translate-x-full">
            <div class="hazard h-1.5"></div>
            <div class="flex items-center justify-between px-6 py-5 border-b line">
                <div>
                    <p class="font-mono text-[10px] uppercase tracking-[0.3em] text-molten-500" x-text="editing ? `ID ${editing.id}` : 'New entry'"></p>
                    <h2 id="drawer-title" class="font-display font-extrabold uppercase text-3xl leading-none mt-1" x-text="editing ? 'Edit product' : 'Add product'"></h2>
                </div>
                <button type="button" class="icon-btn" @click="close()" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>

            <form id="product-form" method="POST" :action="action" enctype="multipart/form-data" class="flex-1 overflow-y-auto px-6 py-6 space-y-5">
                @csrf
                <input type="hidden" name="_method" value="PUT" :disabled="!editing" />
                <input type="hidden" name="_product_id" :value="editing?.id ?? ''" />
                <input type="hidden" name="remove_image" :value="removeImage ? 1 : 0" />

                @if ($errors->product->any())
                    <p class="text-sm font-semibold" style="color:var(--danger)" role="alert">Please fix the highlighted fields.</p>
                @endif

                {{-- Image --}}
                <div>
                    <span class="a-label">Product image</span>
                    <div class="dropzone relative aspect-[16/10] grid place-items-center overflow-hidden cursor-pointer" :class="{ drag: dragging }"
                         @click="$refs.file.click()" @dragover.prevent="dragging = true" @dragleave="dragging = false"
                         @drop.prevent="dragging = false; pickFile($event.dataTransfer.files[0])">
                        <img x-show="preview" :src="preview" alt="" class="absolute inset-0 w-full h-full object-cover" />
                        <div x-show="!preview" class="text-center px-6">
                            <svg class="w-9 h-9 mx-auto text-molten-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 16V4M7 9l5-5 5 5M4 20h16"/></svg>
                            <p class="mt-3 font-semibold">Drop an image or click to upload</p>
                            <p class="text-sm muted">JPG, PNG or WebP — up to 4 MB</p>
                        </div>
                        <input x-ref="file" name="image_file" type="file" accept="image/*" class="sr-only" @click.stop @change="pickFile($event.target.files[0])" />
                    </div>
                    <div class="mt-2 flex gap-2">
                        <input name="image_url" x-model="form.image_url" @change="useUrl()" class="a-field text-sm" placeholder="…or paste an image URL (Unsplash, Pinterest, etc.)" />
                        <button type="button" @click="clearImage()" class="btn btn-ghost px-3! shrink-0" title="Remove image">✕</button>
                    </div>
                    @foreach (['image_file', 'image_url'] as $f)
                        @error($f, 'product') <p class="a-error">{{ $message }}</p> @enderror
                    @endforeach
                </div>

                <label class="block">
                    <span class="a-label">Product name *</span>
                    <input name="name" x-ref="name" x-model="form.name" class="a-field" required placeholder="e.g. Ceramic Fibre Blanket 128kg/m³" @error('name', 'product') aria-invalid="true" @enderror />
                    @error('name', 'product') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <div class="grid grid-cols-2 gap-4">
                    <label class="block">
                        <span class="a-label">Category *</span>
                        <select name="category" x-model="form.category" class="a-field" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->value }}">{{ $category->label() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block">
                        <span class="a-label">Spec badge</span>
                        <input name="spec" x-model="form.spec" class="a-field" placeholder="e.g. 1600°C" />
                        @error('spec', 'product') <p class="a-error">{{ $message }}</p> @enderror
                    </label>
                </div>

                <label class="block">
                    <span class="a-label">Description *</span>
                    <textarea name="description" x-model="form.description" class="a-field min-h-[110px]" required placeholder="What it is and why it matters…" @error('description', 'product') aria-invalid="true" @enderror></textarea>
                    @error('description', 'product') <p class="a-error">{{ $message }}</p> @enderror
                </label>

                <label class="block">
                    <span class="a-label">Typical applications</span>
                    <input name="uses" x-model="form.uses" class="a-field" placeholder="Furnaces · Kilns · Boilers" />
                </label>

                <div class="grid grid-cols-2 gap-4">
                    <label class="block">
                        <span class="a-label">Price (KES)</span>
                        <input name="price" x-model="form.price" type="number" min="0" step="1" class="a-field" placeholder="Blank = on request" />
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
                    <input type="checkbox" name="is_hot" value="1" x-model="form.is_hot" class="w-4 h-4 accent-[#ff6a13]" />
                    <span><span class="font-semibold">High-temperature highlight</span><span class="block text-sm muted">Shows the spec badge in molten orange on the site.</span></span>
                </label>
            </form>

            <div class="px-6 py-4 border-t line flex gap-3">
                <button type="button" class="btn btn-ghost flex-1" @click="close()">Cancel</button>
                <button type="submit" form="product-form" class="btn btn-molten flex-[2] cut" x-text="editing ? 'Save changes' : 'Add product'"></button>
            </div>
        </aside>

        {{-- DELETE MODAL --}}
        <div x-show="confirm" x-cloak x-transition.opacity class="overlay" @click="confirm = null"></div>
        <div x-show="confirm" x-cloak x-transition class="modal panel p-7" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title">
            <p class="font-mono text-[10px] uppercase tracking-[0.3em]" style="color:var(--danger)">Destructive action</p>
            <h3 id="confirm-title" class="mt-2 font-display font-extrabold uppercase text-3xl leading-none">Delete product?</h3>
            <p class="mt-3 muted" x-text="confirm && `“${confirm.name}” will be removed from the catalogue and the public site.`"></p>
            <form method="POST" :action="confirm?.destroy_url" class="mt-6 flex gap-3">
                @csrf @method('DELETE')
                <button type="button" class="btn btn-ghost flex-1" @click="confirm = null">Cancel</button>
                <button type="submit" class="btn btn-danger flex-1" x-ref="confirmYes">Delete</button>
            </form>
        </div>
    </div>
</x-layouts.admin>
