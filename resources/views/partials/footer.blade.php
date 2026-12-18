<footer class="keep-dark relative bg-ink-950 border-t border-white/10 overflow-hidden">
    <div class="brand-bar h-2"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-20 pb-10">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-12">
            <div>
                <h3 class="font-mono text-xs uppercase tracking-mega text-brand-400 mb-5">Services</h3>
                <ul class="space-y-3 text-steel-300">
                    @foreach (\App\Models\Service::published()->ordered()->take(6)->get() as $service)
                        <li><a class="hover:text-white" href="{{ $service->url() }}">{{ $service->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="font-mono text-xs uppercase tracking-mega text-brand-400 mb-5">Products</h3>
                <ul class="space-y-3 text-steel-300">
                    @foreach (\App\Models\Category::lookup()->take(5) as $category)
                        <li><a class="hover:text-white" href="{{ route('products') }}#{{ $category->slug }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h3 class="font-mono text-xs uppercase tracking-mega text-brand-400 mb-5">Contact</h3>
                <ul class="space-y-3 text-steel-300 break-words">
                    <li>
                        <span class="block text-xs font-mono uppercase tracking-widest text-brand-400">Talk to our team</span>
                        <a class="hover:text-white text-2xl font-display font-bold text-white" href="tel:+{{ config('site.phone_team_intl') }}">{{ config('site.phone_team') }}</a>
                    </li>
                    <li>
                        <span class="block text-xs font-mono uppercase tracking-widest text-brand-400">Call</span>
                        <a class="hover:text-white text-lg font-display font-bold text-white" href="tel:+{{ config('site.phone_intl') }}">{{ config('site.phone') }}</a>
                    </li>
                    <li><a class="hover:text-white" href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
                    <li>
                        <a class="hover:text-white" href="{{ config('site.maps_url') }}" target="_blank" rel="noopener">
                            {{ config('site.location') }}
                        </a>
                    </li>
                    <li class="pt-2">
                        <span class="block text-xs font-mono uppercase tracking-widest text-brand-400 mb-2.5">Follow us</span>
                        <div class="flex items-center gap-2.5">
                            @php
                                $fb = config('site.socials.facebook');
                                $ig = config('site.socials.instagram');
                                $tt = config('site.socials.tiktok');
                            @endphp
                            <a href="{{ $fb ?: '#' }}" @if ($fb) target="_blank" rel="noopener" @else onclick="return false;" @endif
                               aria-label="Facebook" title="Facebook"
                               class="w-10 h-10 grid place-items-center border border-white/15 text-steel-200 hover:border-brand-400 hover:bg-brand-600 hover:text-white transition">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M13.5 21v-7.5h2.5l.4-3h-2.9V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 4v2.2H8v3h2.5V21h3z"/></svg>
                            </a>
                            <a href="{{ $ig ?: '#' }}" @if ($ig) target="_blank" rel="noopener" @else onclick="return false;" @endif
                               aria-label="Instagram" title="Instagram"
                               class="w-10 h-10 grid place-items-center border border-white/15 text-steel-200 hover:border-brand-400 hover:bg-brand-600 hover:text-white transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                            </a>
                            <a href="{{ $tt ?: '#' }}" @if ($tt) target="_blank" rel="noopener" @else onclick="return false;" @endif
                               aria-label="TikTok" title="TikTok"
                               class="w-10 h-10 grid place-items-center border border-white/15 text-steel-200 hover:border-brand-400 hover:bg-brand-600 hover:text-white transition">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        <div class="mt-20 font-display font-extrabold uppercase leading-none text-[13vw] lg:text-[9.5rem] text-outline select-none" aria-hidden="true">Dawistet</div>
        <div class="mt-6 pt-6 border-t border-white/10 flex flex-col lg:flex-row gap-3 lg:items-center justify-between text-sm text-steel-400">
            <span>© {{ date('Y') }} {{ config('site.company') }}. All rights reserved.</span>
            <nav class="flex gap-5" aria-label="Legal">
                <a href="{{ route('terms') }}" class="py-2 hover:text-white">Terms of Use</a>
                <a href="{{ route('privacy') }}" class="py-2 hover:text-white">Privacy Policy</a>
            </nav>
        </div>
        @include('partials.powered-by', ['class' => 'mt-8 text-steel-400'])
    </div>
</footer>
