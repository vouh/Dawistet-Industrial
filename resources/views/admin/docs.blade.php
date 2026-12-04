<x-layouts.admin title="Documentation" section="Settings">
    <div class="mb-5 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.22em] muted">Handbook</p>
            <h1 class="font-display font-extrabold uppercase text-2xl sm:text-3xl leading-none">Documentation</h1>
        </div>
        <a href="{{ route('admin.settings') }}" class="btn btn-ghost text-sm self-start">← Settings</a>
    </div>

    @include('partials.docs-viewer', [
        'catalog' => $catalog,
        'page' => $page,
        'topicUrl' => fn (string $slug) => route('admin.docs', $slug),
        'shareMode' => false,
    ])
</x-layouts.admin>
