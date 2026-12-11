@php
    $categoryErrorOpen = $errors->category->any()
        || collect($errors->getBags())->keys()->contains(fn ($k) => str_starts_with((string) $k, 'category_'));
    $whyCardErrorOpen = $errors->why_card->any()
        || collect($errors->getBags())->keys()->contains(fn ($k) => str_starts_with((string) $k, 'why_card_'));
    $initialModal = match (true) {
        $errors->notify->any() => 'emails',
        $categoryErrorOpen => 'categories',
        $whyCardErrorOpen => 'why_cards',
        $errors->admin->any() => 'admins',
        $errors->docs->any() => 'docs',
        filled($openModal ?? null) => $openModal,
        default => null,
    };
@endphp

<x-layouts.admin title="Settings" section="Settings">
    <div class="mb-6">
        <h1 class="font-display font-extrabold uppercase text-2xl sm:text-3xl leading-none">Settings</h1>
        <p class="mt-2 text-sm muted">Open a module to manage it. Changes save the same way as before.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-4"
         x-data="{
            open: @js($initialModal),
            confirm: null,
            copied: null,
            copy(text, key) {
                navigator.clipboard?.writeText(text).then(() => {
                    this.copied = key;
                    setTimeout(() => this.copied = null, 1600);
                });
            },
            close() { this.open = null; this.confirm = null; }
         }"
         @keydown.escape.window="if (confirm) { confirm = null } else { close() }">

        {{-- Module cards --}}
        <button type="button" class="settings-card panel-flat text-left p-5 sm:p-6 hover:border-[var(--brand)] transition border"
                @click="open = 'emails'">
            <span class="settings-card-icon grid place-items-center w-11 h-11 border line mb-4">
                @include('partials.docs-icon', ['icon' => 'inbox', 'class' => 'w-5 h-5'])
            </span>
            <span class="block font-display font-extrabold uppercase text-lg leading-none">Notification emails</span>
            <span class="mt-2 block text-sm muted">{{ count($emails) }} {{ Str::plural('address', count($emails)) }} for new orders &amp; enquiries</span>
        </button>

        <button type="button" class="settings-card panel-flat text-left p-5 sm:p-6 hover:border-[var(--brand)] transition border"
                @click="open = 'categories'">
            <span class="settings-card-icon grid place-items-center w-11 h-11 border line mb-4">
                @include('partials.docs-icon', ['icon' => 'box', 'class' => 'w-5 h-5'])
            </span>
            <span class="block font-display font-extrabold uppercase text-lg leading-none">Product categories</span>
            <span class="mt-2 block text-sm muted">{{ $categories->count() }} {{ Str::plural('category', $categories->count()) }} on the public site</span>
        </button>

        <button type="button" class="settings-card panel-flat text-left p-5 sm:p-6 hover:border-[var(--brand)] transition border"
                @click="open = 'why_cards'">
            <span class="settings-card-icon grid place-items-center w-11 h-11 border line mb-4">
                @include('partials.docs-icon', ['icon' => 'sparkles', 'class' => 'w-5 h-5'])
            </span>
            <span class="block font-display font-extrabold uppercase text-lg leading-none">Why Choose Us cards</span>
            <span class="mt-2 block text-sm muted">{{ $whyCards->count() }} {{ Str::plural('card', $whyCards->count()) }} on the home page</span>
        </button>

        @if ($admins)
            <button type="button" class="settings-card panel-flat text-left p-5 sm:p-6 hover:border-[var(--brand)] transition border"
                    @click="open = 'admins'">
                <span class="settings-card-icon grid place-items-center w-11 h-11 border line mb-4">
                    @include('partials.docs-icon', ['icon' => 'key', 'class' => 'w-5 h-5'])
                </span>
                <span class="block font-display font-extrabold uppercase text-lg leading-none">Admin accounts</span>
                <span class="mt-2 block text-sm muted">{{ $admins->count() }} {{ Str::plural('account', $admins->count()) }} · super admin only</span>
            </button>
        @endif

        <button type="button" class="settings-card panel-flat text-left p-5 sm:p-6 hover:border-[var(--brand)] transition border"
                @click="open = 'docs'">
            <span class="settings-card-icon grid place-items-center w-11 h-11 border line mb-4">
                @include('partials.docs-icon', ['icon' => 'book', 'class' => 'w-5 h-5'])
            </span>
            <span class="block font-display font-extrabold uppercase text-lg leading-none">Documentation</span>
            <span class="mt-2 block text-sm muted">Opens in a new tab · handbook + developer docs</span>
        </button>

        {{-- Overlay for settings modals --}}
        <div x-show="open" x-cloak x-transition.opacity class="overlay" @click="close()"></div>

        {{-- ========== EMAILS ========== --}}
        <div x-show="open === 'emails'" x-cloak x-transition class="dialog-card settings-modal" role="dialog" aria-modal="true" aria-labelledby="settings-emails-title" @click.stop>
            <div class="brand-bar h-1.5 shrink-0"></div>
            <div class="flex items-start justify-between gap-3 p-5 border-b line shrink-0">
                <div>
                    <h2 id="settings-emails-title" class="font-display font-extrabold uppercase text-xl sm:text-2xl leading-none">Notification emails</h2>
                    <p class="mt-2 text-sm muted">Every new website order and enquiry is forwarded to these addresses.</p>
                </div>
                <button type="button" class="icon-btn shrink-0" @click="close()" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
            <div class="p-5 overflow-y-auto">
                <form method="POST" action="{{ route('admin.settings.emails.store') }}" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <label class="flex-1">
                        <span class="sr-only">Email address</span>
                        <input class="a-field" type="email" name="email" value="{{ $errors->notify->any() ? old('email') : '' }}" required maxlength="160" placeholder="name@example.com" @error('email', 'notify') aria-invalid="true" @enderror />
                    </label>
                    <button type="submit" class="btn btn-primary cut px-6">Add email</button>
                </form>
                @error('email', 'notify') <p class="a-error mt-2">{{ $message }}</p> @enderror

                <ul class="mt-5 border-t line">
                    @forelse ($emails as $email)
                        <li class="flex items-center gap-3 py-3 border-b line">
                            <svg class="w-4 h-4 shrink-0 muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v16H4z"/><path d="M4 7l8 6 8-6"/></svg>
                            <span class="flex-1 min-w-0 break-all font-semibold">{{ $email }}</span>
                            <form method="POST" action="{{ route('admin.settings.emails.destroy') }}">
                                @csrf @method('DELETE')
                                <input type="hidden" name="email" value="{{ $email }}" />
                                <button type="submit" class="icon-btn danger w-9! h-9!" aria-label="Remove {{ $email }}" title="Remove">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                </button>
                            </form>
                        </li>
                    @empty
                        <li class="py-6 text-sm muted">No emails yet. New orders and enquiries are only shown in the admin.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        {{-- ========== CATEGORIES ========== --}}
        <div x-show="open === 'categories'" x-cloak x-transition class="dialog-card settings-modal" role="dialog" aria-modal="true" aria-labelledby="settings-categories-title" @click.stop
             x-data="{ adding: @js($errors->category->any()) }"
             @keydown.escape.stop="if (adding) { adding = false } else { close() }">
            <div class="brand-bar h-1.5 shrink-0"></div>

            {{-- List view --}}
            <div x-show="!adding" class="flex flex-col min-h-0 flex-1">
                <div class="flex items-start justify-between gap-3 p-5 border-b line shrink-0">
                    <div class="min-w-0">
                        <h2 id="settings-categories-title" class="font-display font-extrabold uppercase text-xl sm:text-2xl leading-none">Product categories</h2>
                        <p class="mt-2 text-sm muted">{{ $categories->count() }} {{ Str::plural('category', $categories->count()) }} — home strip, product form, and Products filters.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" class="icon-btn" @click="adding = true; $nextTick(() => $refs.addName?.focus())" aria-label="Add category" title="Add category">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                        </button>
                        <button type="button" class="icon-btn" @click="close()" aria-label="Close">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                        </button>
                    </div>
                </div>
                <div class="p-5 overflow-y-auto flex-1 min-h-0">
                    <ul class="border-t line">
                        @forelse ($categories as $category)
                            @php $bag = $errors->getBag('category_'.$category->id); @endphp
                            <li class="py-3 border-b line" x-data="{ editing: @js($bag->any()) }">
                                <div x-show="!editing" class="flex items-center gap-3">
                                    <span class="w-12 h-12 shrink-0 overflow-hidden bg-[var(--panel)] border line">
                                        @if ($category->image_url)
                                            <img src="{{ $category->image_url }}" alt="" class="w-full h-full object-cover" />
                                        @else
                                            <span class="grid place-items-center w-full h-full muted">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 16l4-4 3 3 5-6 4 5M4 20h16V4H4z"/></svg>
                                            </span>
                                        @endif
                                    </span>
                                    <span class="flex-1 min-w-0">
                                        <span class="block font-semibold break-words">{{ $category->name }}</span>
                                        @if ($category->tagline)
                                            <span class="block text-xs muted truncate">{{ $category->tagline }}</span>
                                        @endif
                                        <a href="{{ route('admin.products.index', ['category' => $category->slug]) }}" class="text-xs muted hover:text-brand-400">{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</a>
                                    </span>
                                    <button type="button" class="icon-btn w-9! h-9!" @click="editing = true; $nextTick(() => $refs.name?.select())" aria-label="Edit {{ $category->name }}" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>
                                    </button>
                                    <button type="button" class="icon-btn danger w-9! h-9!" aria-label="Delete {{ $category->name }}" title="Delete"
                                            @click="confirm = @js(['kind' => 'category', 'name' => $category->name, 'count' => $category->products_count, 'url' => route('admin.categories.destroy', $category), 'products' => route('admin.products.index', ['category' => $category->slug])])">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                    </button>
                                </div>
                                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="space-y-3" @keydown.escape.stop="editing = false">
                                    @csrf @method('PUT')
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <label class="flex-1">
                                            <span class="a-label">Name</span>
                                            <input class="a-field" x-ref="name" name="name" value="{{ $bag->any() ? old('name') : $category->name }}" required maxlength="80" @if ($bag->has('name')) aria-invalid="true" @endif />
                                        </label>
                                        <label class="flex-1">
                                            <span class="a-label">Tagline</span>
                                            <input class="a-field" name="tagline" value="{{ $bag->any() ? old('tagline') : $category->tagline }}" maxlength="120" placeholder="Short line under the name" @if ($bag->has('tagline')) aria-invalid="true" @endif />
                                        </label>
                                    </div>
                                    <label class="block">
                                        <span class="a-label">Replace image</span>
                                        <input class="a-field" type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" @if ($bag->has('image_file')) aria-invalid="true" @endif />
                                    </label>
                                    @if ($category->image_url)
                                        <label class="flex items-center gap-2 text-sm">
                                            <input type="checkbox" name="remove_image" value="1" class="accent-[#cc4a0b]" />
                                            Remove current image
                                        </label>
                                    @endif
                                    <div class="flex gap-2">
                                        <button type="button" class="btn btn-ghost flex-1 sm:flex-none" @click="editing = false">Cancel</button>
                                        <button type="submit" class="btn btn-primary cut flex-1 sm:flex-none px-5">Save</button>
                                    </div>
                                </form>
                                @foreach (['name', 'tagline', 'image_file', 'image_url'] as $f)
                                    @if ($bag->has($f)) <p class="a-error mt-2">{{ $bag->first($f) }}</p> @endif
                                @endforeach
                            </li>
                        @empty
                            <li class="py-10 text-center text-sm muted">No categories yet. Tap + to add one before adding products.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Add category view (opened from +) --}}
            <div x-show="adding" x-cloak class="flex flex-col min-h-0 flex-1">
                <div class="flex items-start justify-between gap-3 p-5 border-b line shrink-0">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-brand-400">New</p>
                        <h2 class="mt-1 font-display font-extrabold uppercase text-xl sm:text-2xl leading-none">Add category</h2>
                        <p class="mt-2 text-sm muted">Name, optional tagline, and a photo for the home strip.</p>
                    </div>
                    <button type="button" class="icon-btn shrink-0" @click="adding = false" aria-label="Back to list">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>
                <div class="p-5 overflow-y-auto flex-1 min-h-0">
                    <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <label class="block">
                            <span class="a-label">Name *</span>
                            <input class="a-field" x-ref="addName" name="name" value="{{ $errors->category->any() ? old('name') : '' }}" required maxlength="80" placeholder="e.g. Pipe Insulation" @error('name', 'category') aria-invalid="true" @enderror />
                        </label>
                        <label class="block">
                            <span class="a-label">Tagline <span class="muted font-normal">(optional)</span></span>
                            <input class="a-field" name="tagline" value="{{ $errors->category->any() ? old('tagline') : '' }}" maxlength="120" placeholder="e.g. Thermal supply ready" @error('tagline', 'category') aria-invalid="true" @enderror />
                        </label>
                        <label class="block">
                            <span class="a-label">Category image</span>
                            <input class="a-field" type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" @error('image_file', 'category') aria-invalid="true" @enderror />
                            <span class="mt-1 block text-xs muted">JPG, PNG or WebP — up to 4 MB. Shown on the home category cards.</span>
                        </label>
                        @foreach (['name', 'tagline', 'image_file', 'image_url'] as $f)
                            @error($f, 'category') <p class="a-error">{{ $message }}</p> @enderror
                        @endforeach
                        <div class="flex gap-2 pt-2">
                            <button type="button" class="btn btn-ghost flex-1" @click="adding = false">Cancel</button>
                            <button type="submit" class="btn btn-primary cut flex-[2]">Add category</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ========== WHY CHOOSE US CARDS ========== --}}
        <div x-show="open === 'why_cards'" x-cloak x-transition class="dialog-card settings-modal" role="dialog" aria-modal="true" aria-labelledby="settings-why-cards-title" @click.stop
             x-data="{ adding: @js($errors->why_card->any()) }"
             @keydown.escape.stop="if (adding) { adding = false } else { close() }">
            <div class="brand-bar h-1.5 shrink-0"></div>

            {{-- List view --}}
            <div x-show="!adding" class="flex flex-col min-h-0 flex-1">
                <div class="flex items-start justify-between gap-3 p-5 border-b line shrink-0">
                    <div class="min-w-0">
                        <h2 id="settings-why-cards-title" class="font-display font-extrabold uppercase text-xl sm:text-2xl leading-none">Why Choose Us cards</h2>
                        <p class="mt-2 text-sm muted">{{ $whyCards->count() }} {{ Str::plural('card', $whyCards->count()) }} — shown on the home page and typed in the headline.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" class="icon-btn" @click="adding = true; $nextTick(() => $refs.addWhyTitle?.focus())" aria-label="Add card" title="Add card">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                        </button>
                        <button type="button" class="icon-btn" @click="close()" aria-label="Close">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                        </button>
                    </div>
                </div>
                <div class="p-5 overflow-y-auto flex-1 min-h-0">
                    <ul class="border-t line">
                        @forelse ($whyCards as $card)
                            @php $bag = $errors->getBag('why_card_'.$card->id); @endphp
                            <li class="py-3 border-b line" x-data="{ editing: @js($bag->any()) }">
                                <div x-show="!editing" class="flex items-center gap-3">
                                    <span class="w-12 h-12 shrink-0 overflow-hidden bg-[var(--panel)] border line">
                                        @if ($card->image_url)
                                            <img src="{{ $card->image_url }}" alt="" class="w-full h-full object-cover" />
                                        @else
                                            <span class="grid place-items-center w-full h-full muted">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 16l4-4 3 3 5-6 4 5M4 20h16V4H4z"/></svg>
                                            </span>
                                        @endif
                                    </span>
                                    <span class="flex-1 min-w-0">
                                        <span class="block font-semibold break-words">{{ $card->title }}</span>
                                        <span class="block text-xs muted truncate">{{ $card->description }}</span>
                                    </span>
                                    <button type="button" class="icon-btn w-9! h-9!" @click="editing = true; $nextTick(() => $refs.whyTitle?.select())" aria-label="Edit {{ $card->title }}" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16z"/></svg>
                                    </button>
                                    <button type="button" class="icon-btn danger w-9! h-9!" aria-label="Delete {{ $card->title }}" title="Delete"
                                            @click="confirm = @js(['kind' => 'why_card', 'name' => $card->title, 'url' => route('admin.why-cards.destroy', $card)])">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                    </button>
                                </div>
                                <form x-show="editing" x-cloak method="POST" action="{{ route('admin.why-cards.update', $card) }}" enctype="multipart/form-data" class="space-y-3" @keydown.escape.stop="editing = false">
                                    @csrf @method('PUT')
                                    <label class="block">
                                        <span class="a-label">Title *</span>
                                        <input class="a-field" x-ref="whyTitle" name="title" value="{{ $bag->any() ? old('title') : $card->title }}" required maxlength="80" @if ($bag->has('title')) aria-invalid="true" @endif />
                                    </label>
                                    <label class="block">
                                        <span class="a-label">Description *</span>
                                        <input class="a-field" name="description" value="{{ $bag->any() ? old('description') : $card->description }}" required maxlength="200" @if ($bag->has('description')) aria-invalid="true" @endif />
                                    </label>
                                    <label class="block">
                                        <span class="a-label">Replace image</span>
                                        <input class="a-field" type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" @if ($bag->has('image_file')) aria-invalid="true" @endif />
                                    </label>
                                    @if ($card->image_url)
                                        <label class="flex items-center gap-2 text-sm">
                                            <input type="checkbox" name="remove_image" value="1" class="accent-[#cc4a0b]" />
                                            Remove current image
                                        </label>
                                    @endif
                                    <div class="flex gap-2">
                                        <button type="button" class="btn btn-ghost flex-1 sm:flex-none" @click="editing = false">Cancel</button>
                                        <button type="submit" class="btn btn-primary cut flex-1 sm:flex-none px-5">Save</button>
                                    </div>
                                </form>
                                @foreach (['title', 'description', 'image_file', 'image_url'] as $f)
                                    @if ($bag->has($f)) <p class="a-error mt-2">{{ $bag->first($f) }}</p> @endif
                                @endforeach
                            </li>
                        @empty
                            <li class="py-10 text-center text-sm muted">No cards yet. Tap + to add one.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Add card view (opened from +) --}}
            <div x-show="adding" x-cloak class="flex flex-col min-h-0 flex-1">
                <div class="flex items-start justify-between gap-3 p-5 border-b line shrink-0">
                    <div>
                        <p class="font-mono text-xs uppercase tracking-[0.2em] text-brand-400">New</p>
                        <h2 class="mt-1 font-display font-extrabold uppercase text-xl sm:text-2xl leading-none">Add Why Choose Us card</h2>
                        <p class="mt-2 text-sm muted">Title, short description, and a photo for the home page.</p>
                    </div>
                    <button type="button" class="icon-btn shrink-0" @click="adding = false" aria-label="Back to list">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>
                <div class="p-5 overflow-y-auto flex-1 min-h-0">
                    <form method="POST" action="{{ route('admin.why-cards.store') }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <label class="block">
                            <span class="a-label">Title *</span>
                            <input class="a-field" x-ref="addWhyTitle" name="title" value="{{ $errors->why_card->any() ? old('title') : '' }}" required maxlength="80" placeholder="e.g. Incinerator Builds" @error('title', 'why_card') aria-invalid="true" @enderror />
                        </label>
                        <label class="block">
                            <span class="a-label">Description *</span>
                            <input class="a-field" name="description" value="{{ $errors->why_card->any() ? old('description') : '' }}" required maxlength="200" placeholder="Short summary shown on the card" @error('description', 'why_card') aria-invalid="true" @enderror />
                        </label>
                        <label class="block">
                            <span class="a-label">Card image</span>
                            <input class="a-field" type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif" @error('image_file', 'why_card') aria-invalid="true" @enderror />
                            <span class="mt-1 block text-xs muted">JPG, PNG or WebP — up to 4 MB.</span>
                        </label>
                        @foreach (['title', 'description', 'image_file', 'image_url'] as $f)
                            @error($f, 'why_card') <p class="a-error">{{ $message }}</p> @enderror
                        @endforeach
                        <div class="flex gap-2 pt-2">
                            <button type="button" class="btn btn-ghost flex-1" @click="adding = false">Cancel</button>
                            <button type="submit" class="btn btn-primary cut flex-[2]">Add card</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ========== ADMINS ========== --}}
        @if ($admins)
            @php $links = \App\Http\Controllers\Admin\AdminUserController::loginLinks(); @endphp
            <div x-show="open === 'admins'" x-cloak x-transition class="dialog-card settings-modal" role="dialog" aria-modal="true" aria-labelledby="settings-admins-title" @click.stop>
                <div class="brand-bar h-1.5 shrink-0"></div>
                <div class="flex items-start justify-between gap-3 p-5 border-b line shrink-0">
                    <div>
                        <h2 id="settings-admins-title" class="font-display font-extrabold uppercase text-xl sm:text-2xl leading-none">Admin accounts</h2>
                        <p class="mt-2 text-sm muted">Temporary password first, then their own. Later sign-ins use an emailed code.</p>
                    </div>
                    <button type="button" class="icon-btn shrink-0" @click="close()" aria-label="Close">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                    </button>
                </div>
                <div class="p-5 overflow-y-auto">
                    <form method="POST" action="{{ route('admin.admins.store') }}" class="grid sm:grid-cols-2 gap-3" x-data="{ pw: @js($errors->admin->any() ? old('temp_password', $suggestedPassword) : $suggestedPassword) }">
                        @csrf
                        <label class="block">
                            <span class="a-label">Name</span>
                            <input class="a-field" name="name" value="{{ $errors->admin->any() ? old('name') : '' }}" required maxlength="80" autocomplete="off" placeholder="Full name" @error('name', 'admin') aria-invalid="true" @enderror />
                        </label>
                        <label class="block">
                            <span class="a-label">Email</span>
                            <input class="a-field" type="email" name="email" value="{{ $errors->admin->any() ? old('email') : '' }}" required maxlength="160" autocomplete="off" placeholder="name@example.com" @error('email', 'admin') aria-invalid="true" @enderror />
                        </label>
                        <label class="block sm:col-span-2">
                            <span class="a-label">Temporary password</span>
                            <span class="flex gap-2">
                                <input class="a-field font-mono" name="temp_password" x-model="pw" required minlength="6" maxlength="100" autocomplete="off" spellcheck="false" @error('temp_password', 'admin') aria-invalid="true" @enderror />
                                <button type="button" class="btn btn-ghost shrink-0" title="Generate another" @click="pw = ['Kiln','Brick','Steam','Flame','Boiler','Oven','Torch','Forge','Ember','Cinder'][Math.floor(Math.random() * 10)] + '-' + (1000 + Math.floor(Math.random() * 9000))">New</button>
                            </span>
                            <span class="mt-1 block text-xs muted">At least 6 characters, no spaces.</span>
                        </label>
                        <fieldset class="sm:col-span-2">
                            <legend class="a-label">Role</legend>
                            <div class="grid sm:grid-cols-2 gap-2">
                                @foreach ([\App\Models\User::ADMIN => ['Admin', 'Manages products, orders, enquiries and settings.'], \App\Models\User::SUPER_ADMIN => ['Super admin', 'Everything an admin can do, plus adding and removing admin accounts.']] as $value => [$label, $help])
                                    <label class="flex items-start gap-3 p-3 border line cursor-pointer has-[:checked]:border-[var(--brand)]">
                                        <input type="radio" name="role" value="{{ $value }}" class="mt-1 accent-[#cc4a0b]" @checked(($errors->admin->any() ? old('role') : null) === $value || (! old('role') && $value === \App\Models\User::ADMIN)) />
                                        <span><span class="block font-semibold text-sm">{{ $label }}</span><span class="block text-xs muted">{{ $help }}</span></span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        @if ($errors->admin->any())
                            <p class="a-error sm:col-span-2" role="alert">{{ $errors->admin->first() }}</p>
                        @endif
                        <button type="submit" class="btn btn-primary cut sm:col-span-2 sm:justify-self-start px-6">Create account</button>
                    </form>

                    <ul class="mt-6 border-t line">
                        @foreach ($admins as $admin)
                            @php
                                $details = [...$links, 'Email' => $admin->email];
                                if ($admin->temp_password) {
                                    $details['Temporary password'] = $admin->temp_password;
                                }
                                $message = "Hi {$admin->name}, you have access to the Dawistet admin.\n\nSign in: ".reset($links)."\nEmail: {$admin->email}"
                                    .($admin->temp_password ? "\nTemporary password: {$admin->temp_password}\n\nYou will be asked to choose your own password the first time you sign in." : '');
                            @endphp
                            <li class="border-b line" x-data="{ rowOpen: @js(session('admin_opened') === $admin->id), resetting: false }">
                                <div class="py-4 flex items-center gap-3">
                                    <button type="button" class="flex-1 min-w-0 flex items-center gap-3 text-left" @click="rowOpen = !rowOpen" :aria-expanded="rowOpen.toString()" aria-controls="admin-{{ $admin->id }}">
                                        <svg class="w-4 h-4 shrink-0 muted transition-transform" :class="rowOpen && 'rotate-90'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                                        <span class="min-w-0">
                                            <span class="block font-semibold truncate">{{ $admin->name }}@if ($admin->is(auth()->user()))<span class="muted font-normal"> (you)</span>@endif</span>
                                            <span x-show="rowOpen" x-cloak class="block text-sm muted break-all">{{ $admin->email }}</span>
                                            <span class="mt-1.5 flex flex-wrap gap-2">
                                                <span @class(['pill', 'completed' => $admin->isSuperAdmin(), 'sent' => ! $admin->isSuperAdmin()])>{{ $admin->isSuperAdmin() ? 'Super admin' : 'Admin' }}</span>
                                                @if ($admin->isSuspended())<span class="pill declined">Suspended</span>@endif
                                                @if ($admin->must_change_password)<span class="pill pending">Waiting for first sign-in</span>@endif
                                            </span>
                                        </span>
                                    </button>
                                    @unless ($admin->is(auth()->user()))
                                        <button type="button" class="icon-btn danger shrink-0" @click="confirm = @js(['kind' => 'admin', 'name' => $admin->name, 'email' => $admin->email, 'url' => route('admin.admins.destroy', $admin)])" aria-label="Delete {{ $admin->email }}" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                        </button>
                                    @endunless
                                </div>

                                <div id="admin-{{ $admin->id }}" x-show="rowOpen" x-transition.opacity x-cloak class="pb-5 pl-0 sm:pl-7">
                                    <div class="p-4 panel-2">
                                        <div class="flex items-start justify-between gap-3">
                                            <p class="text-sm font-semibold">Sign-in details</p>
                                            <button type="button" class="text-xs muted hover:text-brand-400 flex items-center gap-1" @click="rowOpen = false">Collapse</button>
                                        </div>
                                        <dl class="mt-3 space-y-2 text-sm">
                                            @foreach ($details as $label => $value)
                                                @php($key = $admin->id.'-'.$label)
                                                <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                                                    <dt class="sm:w-40 shrink-0 muted">{{ $label }}</dt>
                                                    <dd class="flex-1 min-w-0 flex items-center gap-2">
                                                        <code class="flex-1 min-w-0 break-all px-2 py-1.5 font-mono text-[13px]" style="background:var(--panel)">{{ $value }}</code>
                                                        <button type="button" class="icon-btn w-9! h-9! shrink-0" @click="copy(@js($value), @js($key))" aria-label="Copy {{ $label }}" title="Copy">
                                                            <svg x-show="copied !== @js($key)" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="11" height="11"/><path d="M5 15V5h10"/></svg>
                                                            <svg x-show="copied === @js($key)" x-cloak class="w-4 h-4" style="color:var(--ok)" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>
                                                        </button>
                                                    </dd>
                                                </div>
                                            @endforeach
                                        </dl>
                                        @if (! $admin->is(auth()->user()) && ! $admin->temp_password)
                                            <p class="mt-3 text-xs muted">{{ strtok($admin->name, ' ') }} has chosen their own password. Use “Reset password” to give them a new temporary one.</p>
                                        @endif
                                        <div class="mt-4 flex flex-wrap gap-2">
                                            <button type="button" class="btn btn-primary cut text-sm" @click="copy(@js($message), @js($admin->id.'-all'))"
                                                    x-text="copied === @js($admin->id.'-all') ? 'Copied. Paste it in WhatsApp or email' : 'Copy message with all details'">Copy message with all details</button>
                                            @if ($admin->is(auth()->user()))
                                                <span class="self-center text-xs muted">This is you. Change your own password with “Forgot password?” on the sign-in page.</span>
                                            @else
                                                <button type="button" class="btn btn-ghost text-sm" @click="resetting = !resetting" :aria-expanded="resetting.toString()">Reset password</button>
                                                <form method="POST" action="{{ route('admin.admins.role', $admin) }}">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="role" value="{{ $admin->isSuperAdmin() ? \App\Models\User::ADMIN : \App\Models\User::SUPER_ADMIN }}" />
                                                    <button type="submit" class="btn btn-ghost text-sm">{{ $admin->isSuperAdmin() ? 'Make admin' : 'Make super admin' }}</button>
                                                </form>
                                                <form method="POST" action="{{ route($admin->isSuspended() ? 'admin.admins.unsuspend' : 'admin.admins.suspend', $admin) }}">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" class="btn btn-ghost text-sm">{{ $admin->isSuspended() ? 'Unsuspend' : 'Suspend' }}</button>
                                                </form>
                                                <button type="button" class="btn btn-ghost text-sm" style="color:var(--danger)" @click="confirm = @js(['kind' => 'admin', 'name' => $admin->name, 'email' => $admin->email, 'url' => route('admin.admins.destroy', $admin)])">Delete account</button>
                                            @endif
                                        </div>
                                        @if ($admin->isSuspended())
                                            <p class="mt-3 text-xs muted">Suspended {{ $admin->suspended_at->diffForHumans() }}. {{ strtok($admin->name, ' ') }} can’t sign in until you unsuspend the account.</p>
                                        @endif
                                        @unless ($admin->is(auth()->user()))
                                            <form x-show="resetting" x-cloak method="POST" action="{{ route('admin.admins.password', $admin) }}" class="mt-3 flex flex-col sm:flex-row gap-2">
                                                @csrf @method('PUT')
                                                <label class="flex-1">
                                                    <span class="sr-only">New temporary password for {{ $admin->email }}</span>
                                                    <input class="a-field font-mono" name="temp_password" value="{{ \App\Http\Controllers\Admin\AdminUserController::generatePassword() }}" required minlength="6" maxlength="100" autocomplete="off" spellcheck="false" />
                                                </label>
                                                <button type="submit" class="btn btn-primary cut px-5">Set temporary password</button>
                                            </form>
                                        @endunless
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- ========== DOCUMENTATION ========== --}}
        <div x-show="open === 'docs'" x-cloak x-transition class="dialog-card settings-modal" role="dialog" aria-modal="true" aria-labelledby="settings-docs-title" @click.stop>
            <div class="brand-bar h-1.5 shrink-0"></div>
            <div class="flex items-start justify-between gap-3 p-5 border-b line shrink-0">
                <div>
                    <h2 id="settings-docs-title" class="font-display font-extrabold uppercase text-xl sm:text-2xl leading-none">Documentation</h2>
                    <p class="mt-2 text-sm muted">Open docs with a fresh session link (cannot be reused from another browser). Or create share links with an access code and optional expiry.</p>
                </div>
                <button type="button" class="icon-btn shrink-0" @click="close()" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
            </div>
            <div class="p-5 overflow-y-auto space-y-6">
                <form method="POST" action="{{ route('admin.docs.open') }}" target="_blank" rel="noopener">
                    @csrf
                    <button type="submit" class="btn btn-primary cut inline-flex">Open documentation ↗</button>
                </form>
                <p class="text-xs muted -mt-3">Each click creates a new random URL tied to your signed-in session.</p>

                <div x-data="{ mode: @js(old('expires_mode', 'unlimited')) }">
                    <h3 class="font-semibold">Share links</h3>
                    <p class="mt-1 text-sm muted">Guests need the URL <strong>and</strong> access code. After unlock, access stays on that browser session. Delete a link (or let it expire) to revoke it.</p>

                    <form method="POST" action="{{ route('admin.settings.docs.store') }}" class="mt-4 space-y-3">
                        @csrf
                        <label class="block">
                            <span class="sr-only">Label</span>
                            <input class="a-field" name="label" value="{{ $errors->docs->any() ? old('label') : '' }}" maxlength="120" placeholder="Optional label, e.g. Client handbook" @error('label', 'docs') aria-invalid="true" @enderror />
                        </label>
                        @error('label', 'docs') <p class="a-error">{{ $message }}</p> @enderror

                        <div class="grid sm:grid-cols-2 gap-3">
                            <label class="block">
                                <span class="block text-xs font-semibold uppercase tracking-wider muted mb-1.5">Valid for</span>
                                <select class="a-field" name="expires_mode" x-model="mode">
                                    <option value="unlimited">Unlimited (until deleted)</option>
                                    <option value="hours">Hours</option>
                                    <option value="days">Days</option>
                                </select>
                            </label>
                            <label class="block" x-show="mode !== 'unlimited'" x-cloak>
                                <span class="block text-xs font-semibold uppercase tracking-wider muted mb-1.5">Amount</span>
                                <input class="a-field" type="number" name="expires_amount" min="1" max="8760"
                                       value="{{ old('expires_amount', 24) }}"
                                       :required="mode !== 'unlimited'"
                                       @error('expires_amount', 'docs') aria-invalid="true" @enderror />
                            </label>
                        </div>
                        @error('expires_mode', 'docs') <p class="a-error">{{ $message }}</p> @enderror
                        @error('expires_amount', 'docs') <p class="a-error">{{ $message }}</p> @enderror

                        <button type="submit" class="btn btn-primary cut px-6">Create share link</button>
                    </form>

                    <ul class="mt-5 border-t line">
                        @forelse ($docShareLinks as $share)
                            <li class="border-b line" x-data="{ rowOpen: @js(session('docs_opened') === $share->id) }">
                                <div class="py-3 flex items-center gap-3">
                                    <button type="button" class="flex-1 min-w-0 flex items-center gap-3 text-left" @click="rowOpen = !rowOpen" :aria-expanded="rowOpen.toString()">
                                        <svg class="w-4 h-4 shrink-0 muted transition-transform" :class="rowOpen && 'rotate-90'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                                        <span class="min-w-0">
                                            <span class="block font-semibold truncate">{{ $share->label ?: 'Share link' }}</span>
                                            <span class="block text-xs muted">{{ $share->validityLabel() }} · Created {{ $share->created_at->diffForHumans() }}</span>
                                        </span>
                                    </button>
                                    <button type="button" class="icon-btn danger w-9! h-9!" aria-label="Delete share link" title="Delete"
                                            @click="confirm = @js(['kind' => 'share', 'name' => $share->label ?: 'Share link', 'url' => route('admin.settings.docs.destroy', $share)])">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                                    </button>
                                </div>
                                <div x-show="rowOpen" x-cloak x-transition.opacity class="pb-4 pl-0 sm:pl-7">
                                    <div class="p-4 panel-2 space-y-3 text-sm">
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                                            <span class="sm:w-28 shrink-0 muted">URL</span>
                                            <span class="flex-1 min-w-0 flex items-center gap-2">
                                                <code class="flex-1 min-w-0 break-all px-2 py-1.5 font-mono text-[13px]" style="background:var(--panel)">{{ $share->shareUrl() }}</code>
                                                <button type="button" class="icon-btn w-9! h-9! shrink-0" @click="copy(@js($share->shareUrl()), @js('url-'.$share->id))" aria-label="Copy URL" title="Copy">
                                                    <svg x-show="copied !== @js('url-'.$share->id)" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="11" height="11"/><path d="M5 15V5h10"/></svg>
                                                    <svg x-show="copied === @js('url-'.$share->id)" x-cloak class="w-4 h-4" style="color:var(--ok)" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12l5 5L20 7"/></svg>
                                                </button>
                                            </span>
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                                            <span class="sm:w-28 shrink-0 muted">Access code</span>
                                            <span class="flex-1 min-w-0 flex items-center gap-2">
                                                <code class="flex-1 min-w-0 break-all px-2 py-1.5 font-mono text-[13px]" style="background:var(--panel)">{{ $share->code }}</code>
                                                <button type="button" class="icon-btn w-9! h-9! shrink-0" @click="copy(@js($share->code), @js('code-'.$share->id))" aria-label="Copy code" title="Copy">
                                                    <svg x-show="copied !== @js('code-'.$share->id)" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="11" height="11"/><path d="M5 15V5h10"/></svg>
                                                    <svg x-show="copied === @js('code-'.$share->id)" x-cloak class="w-4 h-4" style="color:var(--ok)" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12l5 5L20 7"/></svg>
                                                </button>
                                            </span>
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                                            <span class="sm:w-28 shrink-0 muted">Validity</span>
                                            <span class="flex-1">{{ $share->validityLabel() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="py-6 text-sm muted">No share links yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        {{-- Nested confirms (above settings modal) --}}
        <div x-show="confirm" x-cloak x-transition.opacity class="overlay" style="z-index:80" @click="confirm = null"></div>
        <div x-show="confirm" x-cloak x-transition class="modal panel p-7" style="z-index:90" role="alertdialog" aria-modal="true" @click.stop>
            <template x-if="confirm && confirm.kind === 'category' && confirm.count > 0">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.3em]" style="color:var(--warn)">Can’t delete yet</p>
                    <h3 class="mt-2 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none" x-text="`“${confirm.name}” is in use`"></h3>
                    <p class="mt-3 muted" x-text="`${confirm.count} ${confirm.count === 1 ? 'product is' : 'products are'} in this category. Move or delete ${confirm.count === 1 ? 'it' : 'them'} first.`"></p>
                    <div class="mt-6 flex gap-3">
                        <button type="button" class="btn btn-ghost flex-1" @click="confirm = null">Close</button>
                        <a :href="confirm.products" class="btn btn-primary cut flex-1">View products</a>
                    </div>
                </div>
            </template>
            <template x-if="confirm && confirm.kind === 'category' && confirm.count === 0">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.3em]" style="color:var(--danger)">Destructive action</p>
                    <h3 class="mt-2 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none" x-text="`Delete “${confirm.name}”?`"></h3>
                    <p class="mt-3 muted">It will be removed from the product form and the Products page.</p>
                    <form method="POST" :action="confirm.url" class="mt-6 flex gap-3">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-ghost flex-1" @click="confirm = null">Cancel</button>
                        <button type="submit" class="btn btn-danger flex-1">Delete</button>
                    </form>
                </div>
            </template>
            <template x-if="confirm && confirm.kind === 'why_card'">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.3em]" style="color:var(--danger)">Destructive action</p>
                    <h3 class="mt-2 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none" x-text="`Delete “${confirm.name}”?`"></h3>
                    <p class="mt-3 muted">It will be removed from the home page Why Choose Us section.</p>
                    <form method="POST" :action="confirm.url" class="mt-6 flex gap-3">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-ghost flex-1" @click="confirm = null">Cancel</button>
                        <button type="submit" class="btn btn-danger flex-1">Delete</button>
                    </form>
                </div>
            </template>
            <template x-if="confirm && confirm.kind === 'admin'">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.3em]" style="color:var(--danger)">Can’t be undone</p>
                    <h3 class="mt-2 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none" x-text="`Delete ${confirm?.name}?`"></h3>
                    <p class="mt-3 muted" x-text="confirm && `${confirm.email} will no longer be able to sign in.`"></p>
                    <form method="POST" :action="confirm?.url" class="mt-6 flex gap-3" x-data="{ busy: false }" @submit="if (busy) { $event.preventDefault() } else { busy = true }">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-ghost flex-1" @click="confirm = null" :disabled="busy">Cancel</button>
                        <button type="submit" class="btn btn-danger flex-1" :disabled="busy" x-text="busy ? 'Deleting…' : 'Delete'">Delete</button>
                    </form>
                </div>
            </template>
            <template x-if="confirm && confirm.kind === 'share'">
                <div>
                    <p class="font-mono text-xs uppercase tracking-[0.3em]" style="color:var(--danger)">Can’t be undone</p>
                    <h3 class="mt-2 font-display font-extrabold uppercase text-xl sm:text-3xl leading-none" x-text="`Delete “${confirm?.name}”?`"></h3>
                    <p class="mt-3 muted">That share URL will stop working immediately. Anyone with the old link will need a new one.</p>
                    <form method="POST" :action="confirm?.url" class="mt-6 flex gap-3" x-data="{ busy: false }" @submit="if (busy) { $event.preventDefault() } else { busy = true }">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-ghost flex-1" @click="confirm = null" :disabled="busy">Cancel</button>
                        <button type="submit" class="btn btn-danger flex-1" :disabled="busy" x-text="busy ? 'Deleting…' : 'Delete link'">Delete link</button>
                    </form>
                </div>
            </template>
        </div>
    </div>
</x-layouts.admin>
