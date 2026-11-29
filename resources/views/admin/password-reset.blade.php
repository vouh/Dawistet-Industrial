<x-admin.auth-shell title="Set a new password">
    <form method="POST" action="{{ route('admin.password.reset') }}" @class(['panel p-8', 'shake' => $errors->any()])
          x-data="{ busy: false, left: {{ max(0, (int) $expiresAt - now()->timestamp) }}, ends: 0, get clock() { return Math.floor(this.left / 60) + ':' + String(this.left % 60).padStart(2, '0') } }"
          x-init="ends = Date.now() + left * 1000; const t = setInterval(() => { left = Math.max(0, Math.round((ends - Date.now()) / 1000)); if (!left) clearInterval(t) }, 1000)"
          @submit="busy = true">
        @csrf
        <h1 class="text-sm text-center">Enter the reset code sent to your email and choose a new password</h1>

        <label class="block mt-5">
            <span class="a-label">Code</span>
            <input class="a-field text-center font-mono text-2xl tracking-[0.4em]" type="text" name="code" required autofocus
                   inputmode="numeric" autocomplete="one-time-code" maxlength="7" placeholder="000000" @error('code') aria-invalid="true" @enderror />
        </label>
        <p class="mt-2 text-xs text-center muted">
            <span x-show="left > 0">Expires in <strong class="font-mono" x-text="clock"></strong></span>
            <span x-show="!left" x-cloak role="alert" style="color:var(--danger)">Code expired. Ask for a new one.</span>
        </p>

        <div class="mt-5">@include('admin.partials.new-password-fields')</div>

        @if ($errors->any())
            <ul class="mt-4 space-y-1 text-sm font-semibold" style="color:var(--danger)" role="alert">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif

        <button type="submit" class="btn btn-primary w-full mt-6 py-4" :disabled="busy || !left" x-text="busy ? 'Saving…' : 'Set new password'">Set new password</button>
    </form>
    <a href="{{ route('admin.password.forgot') }}" class="mt-6 block text-center text-sm muted hover:text-brand-400">Send a new code</a>
</x-admin.auth-shell>
