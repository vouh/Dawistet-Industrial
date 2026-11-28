<x-layouts.site
    title="Contact & Request a Quote | Dawistet Industrial"
    description="Request a quote for industrial insulation, refractory materials or installation. Call {{ config('site.phone') }} or message Dawistet on WhatsApp.">

    <section class="relative overflow-hidden bg-ink-900 grid-bg">
        <div class="absolute inset-0 heat-glow"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 pt-40 pb-20">
            <p class="reveal font-mono text-xs uppercase tracking-mega text-molten-400 flex items-center gap-3"><span class="w-10 h-px bg-molten-500"></span> Contact</p>
            <h1 class="reveal mt-6 font-display font-extrabold uppercase leading-[.86] text-[14vw] sm:text-[10vw] lg:text-[8.5rem] text-white" data-delay="1">Let's get<br /><span class="text-molten-500">to work.</span></h1>
        </div>
    </section>

    <section id="quote" class="scroll-mt-24 py-20 sm:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid lg:grid-cols-12 gap-12">
            {{-- Contact cards --}}
            <aside class="lg:col-span-5 space-y-4">
                <a href="tel:+{{ config('site.phone_intl') }}" class="reveal group block border border-white/10 hover:border-molten-500 p-7 transition">
                    <p class="font-mono text-xs uppercase tracking-mega text-molten-500">Call</p>
                    <p class="mt-2 font-display font-extrabold text-4xl sm:text-5xl text-white group-hover:text-molten-400 transition">{{ config('site.phone') }}</p>
                </a>
                <a href="https://wa.me/{{ config('site.phone_intl') }}" target="_blank" rel="noopener" class="reveal group block border border-white/10 hover:border-[#25D366] p-7 transition" data-delay="1">
                    <p class="font-mono text-xs uppercase tracking-mega text-[#25D366]">WhatsApp</p>
                    <p class="mt-2 font-display font-extrabold text-3xl text-white">Chat with our team →</p>
                </a>
                <a href="mailto:{{ config('site.email') }}" class="reveal group block border border-white/10 hover:border-molten-500 p-7 transition" data-delay="2">
                    <p class="font-mono text-xs uppercase tracking-mega text-molten-500">Email</p>
                    <p class="mt-2 text-lg sm:text-xl font-semibold text-white break-all group-hover:text-molten-400 transition">{{ config('site.email') }}</p>
                </a>
                <div class="reveal border border-white/10 p-7" data-delay="3">
                    <p class="font-mono text-xs uppercase tracking-mega text-molten-500">Service area</p>
                    <p class="mt-2 text-lg text-white">Nairobi &amp; nationwide, Kenya</p>
                    <p class="mt-1 text-steel-400">Site visits available for installation projects.</p>
                </div>
            </aside>

            {{-- Quote form --}}
            <div class="lg:col-span-7">
                @if (session('enquiry_whatsapp'))
                    <div class="relative bg-ink-900 border border-white/10 p-6 sm:p-10" role="status">
                        <div class="hazard h-1.5 -mt-6 sm:-mt-10 -mx-6 sm:-mx-10 mb-8"></div>
                        <p class="font-mono text-xs uppercase tracking-mega text-molten-500">Request received</p>
                        <h2 class="mt-2 font-display font-extrabold uppercase text-4xl sm:text-5xl text-white">Thanks — we've got it.</h2>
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
                        <div class="hazard h-1.5 -mt-6 sm:-mt-10 -mx-6 sm:-mx-10 mb-8"></div>
                        <h2 class="font-display font-extrabold uppercase text-4xl sm:text-5xl text-white">Request a quote</h2>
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
                                    <input class="field mt-2" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" autocomplete="{{ $autocomplete }}" placeholder="{{ $placeholder }}" @required($required) @error($field) aria-invalid="true" @enderror />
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
                                <textarea class="field mt-2 min-h-[150px]" name="message" required placeholder="Quantities, dimensions, operating temperature, site location, timeline..." @error('message') aria-invalid="true" @enderror>{{ old('message', $prefill) }}</textarea>
                                @error('message') <span class="mt-1 block text-sm text-red-300">{{ $message }}</span> @enderror
                            </label>
                        </div>

                        <button type="submit" class="btn-molten mt-8 w-full sm:w-auto inline-flex items-center justify-center gap-3 bg-molten-500 text-ink-950 font-bold uppercase tracking-wider px-10 py-5 cut-corner-sm transition-colors">
                            Send request <span aria-hidden="true">→</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </section>
</x-layouts.site>
