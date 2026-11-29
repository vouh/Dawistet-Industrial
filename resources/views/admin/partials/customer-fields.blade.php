{{-- Customer details for the order form. Expects $doc (Order). --}}
<section class="panel-flat p-5 sm:p-6">
    <h2 class="font-display font-extrabold uppercase text-2xl">Customer</h2>
    <div class="mt-4 grid sm:grid-cols-2 gap-4">
        @foreach ([
            ['customer_name', 'Name *', 'text', true],
            ['company', 'Company', 'text', false],
            ['phone', 'Phone', 'tel', false],
            ['email', 'Email', 'email', false],
        ] as [$field, $label, $type, $required])
            <label class="block">
                <span class="a-label">{{ $label }}</span>
                <input class="a-field" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $doc->$field) }}" maxlength="{{ \App\Support\InputRules::MAX[$field === 'customer_name' ? 'name' : $field] }}" @if ($type === 'tel') @include('partials.phone-attrs') @endif @required($required) @error($field) aria-invalid="true" @enderror />
                @error($field) <p class="a-error">{{ $message }}</p> @enderror
            </label>
        @endforeach
    </div>
</section>
