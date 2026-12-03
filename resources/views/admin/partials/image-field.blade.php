{{-- Image picker for the catalogPage drawer: upload, drop, paste a URL, or remove. Needs $label and $bag (error bag). --}}
<div>
    <span class="a-label">{{ $label }}</span>
    <div class="dropzone relative aspect-[2/1] grid place-items-center overflow-hidden cursor-pointer" :class="{ drag: dragging }"
         @click="$refs.file.click()" @dragover.prevent="dragging = true" @dragleave="dragging = false"
         @drop.prevent="dragging = false; pickFile($event.dataTransfer.files[0])">
        <img x-show="preview" :src="preview" alt="" class="absolute inset-0 w-full h-full object-cover" />
        <div x-show="!preview" class="text-center px-6">
            <svg class="w-9 h-9 mx-auto text-brand-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 16V4M7 9l5-5 5 5M4 20h16"/></svg>
            <p class="mt-3 font-semibold">Drop an image or click to upload</p>
            <p class="text-sm muted">JPG, PNG or WebP — up to 4 MB</p>
        </div>
        <input x-ref="file" name="image_file" type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="sr-only" @click.stop @change="pickFile($event.target.files[0])" />
    </div>
    <div class="mt-2 flex gap-2">
        {{-- type=text (not url): a relative path like images/foo.webp must not block the whole form with a silent browser error; the server validates http(s) URLs. --}}
        <input name="image_url" type="text" inputmode="url" autocomplete="url" maxlength="2048" x-model="form.image_url" @change="useUrl()" class="a-field text-sm" placeholder="…or paste an image URL (Unsplash, Pinterest, etc.)" />
        <button type="button" @click="clearImage()" class="btn btn-ghost px-3! shrink-0" title="Remove image">✕</button>
    </div>
    @foreach (['image_file', 'image_url'] as $f)
        @error($f, $bag) <p class="a-error">{{ $message }}</p> @enderror
    @endforeach
</div>
