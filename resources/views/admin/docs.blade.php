<x-layouts.admin title="How to" section="Settings">
    <div class="mb-5 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.22em] muted">Handbook</p>
            <h1 class="font-display font-extrabold uppercase text-2xl sm:text-3xl leading-none">How to</h1>
            <p class="mt-2 text-sm muted">Topics load from the how-to JSON. Pick one on the left to read it.</p>
        </div>
        <a href="{{ route('admin.settings') }}" class="btn btn-ghost text-sm self-start">← Settings</a>
    </div>

    @include('partials.docs-viewer', ['dataUrl' => $dataUrl])
</x-layouts.admin>
