<x-admin.auth-shell title="Forgot password">
    <form method="POST" action="{{ route('admin.password.forgot') }}" @class(['panel p-8', 'shake' => $errors->any()])
          x-data="{ busy: false }" @submit="busy = true">
        @csrf
        <h1 class="text-sm text-center">Enter your email</h1>

        <label class="block mt-5">
            <span class="a-label">Email</span>
            <input class="a-field" type="email" name="email" value="{{ old('email') }}" required autofocus maxlength="160" autocomplete="username" placeholder="you@dawistet.co.ke" @error('email') aria-invalid="true" @enderror />
        </label>

        @if ($errors->any())
            <p class="mt-4 text-sm font-semibold" style="color:var(--danger)" role="alert">{{ $errors->first() }}</p>
        @elseif (session('status'))
            <p class="mt-4 text-sm font-semibold" style="color:var(--ok)" role="status">{{ session('status') }}</p>
        @endif

        <button type="submit" class="btn btn-primary w-full mt-6 py-4" :disabled="busy" x-text="busy ? 'Sending…' : 'Send reset link'">Send reset link</button>
    </form>
    <a href="{{ route('admin.login') }}" class="mt-6 block text-center text-sm muted hover:text-brand-400">← Back to sign in</a>
</x-admin.auth-shell>
