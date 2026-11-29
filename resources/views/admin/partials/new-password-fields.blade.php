{{-- New password + confirmation, with show/hide and a live checklist that mirrors InputRules::newPassword(). --}}
<div x-data="{ show: false, pw: '', again: '',
        get rules() { return [
            ['At least 8 characters', this.pw.length >= 8],
            ['A capital letter', /[A-Z]/.test(this.pw)],
            ['A lowercase letter', /[a-z]/.test(this.pw)],
            ['A number', /[0-9]/.test(this.pw)],
            ['A special character, e.g. ! @ # $', /[^A-Za-z0-9\s]/.test(this.pw)],
        ] } }" class="space-y-4">
    <div>
        <label for="password" class="a-label">New password</label>
        <div class="relative">
            <input id="password" class="a-field pr-12" :type="show ? 'text' : 'password'" type="password" name="password" x-model="pw" required minlength="8" maxlength="200" autocomplete="new-password" @error('password') aria-invalid="true" @enderror aria-describedby="password-rules" />
            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 w-12 grid place-items-center muted hover:text-brand-400"
                    :aria-label="show ? 'Hide passwords' : 'Show passwords'" aria-label="Show passwords" :aria-pressed="show.toString()">
                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A9.7 9.7 0 0112 5c6.5 0 10 7 10 7a17.6 17.6 0 01-3.2 4.2M6.6 6.6C3.9 8.4 2 12 2 12s3.5 7 10 7a9.8 9.8 0 005.4-1.6"/></svg>
            </button>
        </div>
        <ul id="password-rules" class="mt-2 grid grid-cols-1 gap-1 text-xs">
            <template x-for="[label, ok] in rules" :key="label">
                <li class="flex items-center gap-2" :style="ok ? 'color:var(--ok)' : ''" :class="!ok && 'muted'">
                    <svg x-show="ok" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12l5 5L20 7"/></svg>
                    <svg x-show="!ok" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/></svg>
                    <span x-text="label"></span><span class="sr-only" x-text="ok ? '(done)' : '(missing)'"></span>
                </li>
            </template>
        </ul>
    </div>
    <label class="block">
        <span class="a-label">Type it again</span>
        <input class="a-field" :type="show ? 'text' : 'password'" type="password" name="password_confirmation" x-model="again" required maxlength="200" autocomplete="new-password" />
        <span x-show="again && again !== pw" x-cloak class="mt-1 block text-xs" style="color:var(--danger)">The two passwords don’t match yet.</span>
    </label>
</div>
