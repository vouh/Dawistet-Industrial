<x-layouts.site
    title="Contact Dawistet Industrial | Request a Quote — Kenya"
    description="Contact Dawistet Industrial (Dawistet Technology Industrial Limited). Request a quote for insulation, refractory materials or installation. Call {{ config('site.phone') }} or WhatsApp."
    :keywords="['contact Dawistet', 'Dawistet phone', 'Dawistet Industrial Nairobi', 'insulation quote Kenya', 'refractory materials price Kenya', 'insulation suppliers Nairobi phone', 'industrial installation quote']"
    :schema="[\App\Support\Seo::breadcrumbs(['Home' => route('home'), 'Contact' => route('contact')])]">

    <h1 class="sr-only">Contact Dawistet</h1>

    <section id="quote" class="scroll-mt-24 pt-24 sm:pt-28 pb-16 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="mb-8 sm:mb-10">
                <h2 class="font-display font-extrabold uppercase text-3xl sm:text-5xl text-white leading-[1]">Get a <span class="text-brand-400">quote</span></h2>
            </div>
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-10">
            {{-- Contact cards --}}
            <aside class="lg:col-span-5 space-y-3">
                <a href="tel:+{{ config('site.phone_team_intl') }}" class="group block border border-white/10 bg-ink-900 hover:border-brand-500 p-5 sm:p-6 transition">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-400">Talk to our team</p>
                    <p class="mt-2 font-display font-extrabold text-3xl sm:text-4xl text-white group-hover:text-brand-300 transition">{{ config('site.phone_team') }}</p>
                </a>
                <a href="tel:+{{ config('site.phone_intl') }}" class="group block border border-white/10 bg-ink-900 hover:border-brand-500 p-5 sm:p-6 transition">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-400">Call</p>
                    <p class="mt-2 font-display font-extrabold text-3xl sm:text-4xl text-white group-hover:text-brand-300 transition">{{ config('site.phone') }}</p>
                </a>
                <a href="https://wa.me/{{ config('site.phone_intl') }}" target="_blank" rel="noopener" class="group block border border-white/10 bg-ink-900 hover:border-[#25D366] p-5 sm:p-6 transition">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-[#25D366]">WhatsApp</p>
                    <p class="mt-2 font-display font-extrabold text-2xl text-white">Chat with our team →</p>
                </a>
                <a href="mailto:{{ config('site.email') }}" class="group block border border-white/10 bg-ink-900 hover:border-brand-500 p-5 sm:p-6 transition">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-400">Email</p>
                    <p class="mt-2 text-base sm:text-lg font-semibold text-white break-all group-hover:text-brand-300 transition">{{ config('site.email') }}</p>
                </a>
                <a href="{{ config('site.maps_url') }}" target="_blank" rel="noopener" class="group block border border-white/10 bg-ink-900 hover:border-brand-500 p-5 sm:p-6 transition">
                    <p class="font-mono text-xs uppercase tracking-[0.22em] text-brand-400">Location</p>
                    <p class="mt-2 text-lg text-white group-hover:text-brand-300 transition">{{ config('site.location') }}</p>
                    <p class="mt-1 text-sm text-steel-400">Nairobi &amp; nationwide · Open in Google Maps →</p>
                </a>
            </aside>

            {{-- Quote form --}}
            <div class="lg:col-span-7">
                @if (session('enquiry_whatsapp'))
                    <div class="relative bg-ink-900 border border-white/10 p-6 sm:p-10" role="status">
                        <div class="brand-bar h-1.5 -mt-6 sm:-mt-10 -mx-6 sm:-mx-10 mb-8"></div>
                        <p class="font-mono text-xs uppercase tracking-mega text-brand-400">Request received</p>
                        <h2 class="mt-2 font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-5xl text-white">Thanks — we've got it.</h2>
                        <p class="mt-3 text-steel-300">Your request is with our team and we'll be in touch shortly. For the fastest reply, send it to us on WhatsApp too.</p>
                        <div class="mt-8 flex flex-wrap gap-4">
                            <a href="{{ session('enquiry_whatsapp') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-3 bg-[#25D366] text-ink-950 font-bold uppercase tracking-wider px-8 py-5 transition hover:brightness-110">
                                Send on WhatsApp <span aria-hidden="true">→</span>
                            </a>
                            <a href="{{ route('contact') }}#quote" class="inline-flex items-center gap-3 border border-white/25 text-white hover:border-white font-bold uppercase tracking-wider px-8 py-5 transition">New request</a>
                        </div>
                    </div>
                @else
                    <form method="POST" action="{{ route('enquiries.store') }}" class="reveal relative bg-ink-900 border border-white/10 p-6 sm:p-10">
                        @csrf
                        <div class="brand-bar h-1.5 -mt-6 sm:-mt-10 -mx-6 sm:-mx-10 mb-8"></div>
                        <h2 class="font-display font-extrabold uppercase text-[2rem] min-[380px]:text-4xl sm:text-5xl text-white">Request a quote</h2>
                        <p class="mt-2 text-steel-400">Tell us what you need and our team will get back to you — by phone, email or WhatsApp.</p>

                        @if ($errors->any())
                            <p class="mt-6 border border-red-400/40 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-300" role="alert">Please check the highlighted fields.</p>
                        @endif

                        {{-- Honeypot for bots; hidden from people and screen readers. --}}
                        <div class="hidden" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off" /></div>

                        <div class="mt-8 grid sm:grid-cols-2 gap-5">
                            @foreach ([
                                ['name', 'Name *', 'text', 'name', 'Your full name', true],
                                ['company', 'Company', 'text', 'organization', 'Company name', false],
                                ['phone', 'Phone *', 'tel', 'tel', '07xx xxx xxx', true],
                                ['email', 'Email', 'email', 'email', 'you@company.com', false],
                            ] as [$field, $label, $type, $autocomplete, $placeholder, $required])
                                <label class="block">
                                    <span class="font-mono text-xs uppercase tracking-widest text-steel-300">{{ $label }}</span>
                                    <input class="field mt-2" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" placeholder="{{ $placeholder }}" maxlength="{{ \App\Support\InputRules::MAX[$field] }}" @if ($type === 'tel') @include('partials.phone-attrs') @endif @required($required) @error($field) aria-invalid="true" @enderror />
                                    @error($field) <span class="mt-1 block text-sm text-red-300">{{ $message }}</span> @enderror
                                </label>
                            @endforeach
                            <label class="block sm:col-span-2">
                                <span class="font-mono text-xs uppercase tracking-widest text-steel-300">I'm interested in *</span>
                                <select class="field mt-2" name="interest" required @error('interest') aria-invalid="true" @enderror>
                                    <option value="" disabled @selected(! old('interest'))>Select one</option>
                                    @foreach (config('site.interests') as $group => $options)
                                        @if ($group)<optgroup label="{{ $group }}">@endif
                                        @foreach ($options as $option)
                                            <option @selected(old('interest') === $option)>{{ $option }}</option>
                                        @endforeach
                                        @if ($group)</optgroup>@endif
                                    @endforeach
                                </select>
                                @error('interest') <span class="mt-1 block text-sm text-red-300">{{ $message }}</span> @enderror
                            </label>
                            <label class="block sm:col-span-2">
                                <span class="font-mono text-xs uppercase tracking-widest text-steel-300">Project details *</span>
                                <textarea class="field mt-2 min-h-[150px]" name="message" required maxlength="{{ \App\Support\InputRules::MAX['message'] }}" placeholder="Quantities, dimensions, operating temperature, site location, timeline..." @error('message') aria-invalid="true" @enderror>{{ old('message', $prefill) }}</textarea>
                                @error('message') <span class="mt-1 block text-sm text-red-300">{{ $message }}</span> @enderror
                            </label>
                        </div>

                        <button type="submit" class="btn-primary mt-8 w-full sm:w-auto inline-flex items-center justify-center gap-3 font-bold uppercase tracking-wider px-10 py-5 cut-corner-sm transition-colors">
                            Send request <span aria-hidden="true">→</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
        </div>
    </section>

    <x-cta title="Prefer to speak with someone now?">
        <x-cta-button href="tel:+{{ config('site.phone_team_intl') }}" icon="☎">Talk to our team</x-cta-button>
        <x-cta-button href="tel:+{{ config('site.phone_intl') }}" icon="☎" outline>{{ config('site.phone') }}</x-cta-button>
    </x-cta>
</x-layouts.site>
