<x-admin.auth-shell title="Forgot password">
    <form method="POST" action="{{ route('admin.password.forgot') }}" @class(['panel p-8', 'shake' => $errors->any()])
          x-data="{ busy: false }" @submit="busy = true">
        @csrf
        <h1 class="font-display font-extrabold uppercase text-3xl leading-none text-center">Forgot password</h1>
        <p class="mt-3 text-sm muted text-center">We’ll email you a code to set a new password.</p>

        <label class="block mt-6">
            <span class="a-label">Email</span>
            <input class="a-field" type="email" name="email" value="{{ old('email') }}" required autofocus maxlength="160" autocomplete="username" placeholder="you@dawistet.co.ke" @error('email') aria-invalid="true" @enderror />
        </label>

        @if ($errors->any())
            <p class="mt-4 text-sm font-semibold" style="color:var(--danger)" role="alert">{{ $errors->first() }}</p>
        @endif

        <button type="submit" class="btn btn-primary w-full mt-6 py-4" :disabled="busy" x-text="busy ? 'Sending…' : 'Send reset code'">Send reset code</button>
    </form>
    <a href="{{ route('admin.login') }}" class="mt-6 block text-center text-sm muted hover:text-brand-400">← Back to sign in</a>
</x-admin.auth-shell>
