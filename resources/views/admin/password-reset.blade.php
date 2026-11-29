<x-admin.auth-shell title="Set a new password">
    @if ($valid)
        <form method="POST" action="{{ route('admin.password.store') }}" @class(['panel p-8', 'shake' => $errors->any()])
              x-data="{ busy: false }" @submit="busy = true">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}" />
            <input type="hidden" name="email" value="{{ $email }}" />
            <h1 class="text-sm text-center">Enter a new password for <strong class="break-all">{{ $email }}</strong></h1>

            <div class="mt-5">@include('admin.partials.new-password-fields')</div>

            @if ($errors->any())
                <ul class="mt-4 space-y-1 text-sm font-semibold" style="color:var(--danger)" role="alert">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            @endif

            <button type="submit" class="btn btn-primary w-full mt-6 py-4" :disabled="busy" x-text="busy ? 'Saving…' : 'Set new password'">Set new password</button>
        </form>
    @else
        <div class="panel p-8 text-center" role="alert">
            <h1 class="text-sm">This reset link has expired or was already used.</h1>
            <a href="{{ route('admin.password.forgot') }}" class="btn btn-primary w-full mt-6 py-4">Get a new link</a>
        </div>
    @endif
    <a href="{{ route('admin.login') }}" class="mt-6 block text-center text-sm muted hover:text-brand-400">← Back to sign in</a>
</x-admin.auth-shell>
