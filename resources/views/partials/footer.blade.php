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
                    @foreach (\App\Models\Category::lookup() as $category)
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
