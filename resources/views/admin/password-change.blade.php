<x-admin.auth-shell title="New password">
    <form method="POST" action="{{ route('admin.password.update') }}" @class(['panel p-8', 'shake' => $errors->any()])
          x-data="{ busy: false }" @submit="busy = true">
        @csrf @method('PUT')
        <h1 class="text-sm text-center">Enter a new password</h1>

        <div class="mt-5">@include('admin.partials.new-password-fields')</div>

        @if ($errors->any())
            <ul class="mt-4 space-y-1 text-sm font-semibold" style="color:var(--danger)" role="alert">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif

        <button type="submit" class="btn btn-primary w-full mt-6 py-4" :disabled="busy" x-text="busy ? 'Saving…' : 'Save and continue'">Save and continue</button>
    </form>
    <form method="POST" action="{{ route('admin.logout') }}" class="mt-6 text-center">
        @csrf
        <button type="submit" class="text-sm muted hover:text-brand-400">Sign out</button>
    </form>
</x-admin.auth-shell>
