<x-layouts.admin title="Settings" section="Settings">
    <section class="panel-flat p-5 sm:p-6 max-w-2xl">
        <h2 class="font-display font-extrabold uppercase text-2xl leading-none">Notification emails</h2>
        <p class="mt-2 text-sm muted">Every new website order and enquiry is forwarded to these addresses.</p>

        <form method="POST" action="{{ route('admin.settings.emails.store') }}" class="mt-5 flex flex-col sm:flex-row gap-3">
            @csrf
            <label class="flex-1">
                <span class="sr-only">Email address</span>
                <input class="a-field" type="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com" @error('email', 'notify') aria-invalid="true" @enderror />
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
    </section>
</x-layouts.admin>
