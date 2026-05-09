<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @php
            $locale = app()->getLocale();
            $siteName = setting('site_name', config('app.name'));
            $defaultTitle = setting($locale === 'en' ? 'seo_title_en' : 'seo_title_tr', $siteName);
            $defaultDescription = setting(
                $locale === 'en' ? 'seo_description_en' : 'seo_description_tr',
                $siteName,
            );
            $metaTitle = $metaTitle ?? $defaultTitle;
            $metaDescription = $metaDescription ?? $defaultDescription;
            $faviconPath = setting('favicon_path');
            $faviconUrl = $faviconPath ? asset('storage/'.$faviconPath) : asset('images/favicon.svg');
            $logoPath = setting('logo_path');
            $logoUrl = $logoPath ? asset('storage/'.$logoPath) : asset('images/logo.svg');
            $tickerEnabled = setting('home_ticker_enabled', '1') === '1';
            $tickerSpeed = max(20, min(180, (int) setting('home_ticker_speed', 65)));
            $tickerVisible = $tickerEnabled && $tickerItems->isNotEmpty();
            $headerTopOffset = $tickerVisible ? '2.25rem' : '0';
            $mainTopClass = $tickerVisible ? 'pt-28' : 'pt-20';
            $headerPages = $headerPages ?? $navigationPages ?? collect();
            $footerPages = $footerPages ?? collect();
        @endphp

        <title>{{ $metaTitle === $siteName ? $siteName : "{$metaTitle} | {$siteName}" }}</title>
        <meta name="description" content="{{ $metaDescription }}">
        <meta name="keywords" content="{{ setting('seo_keywords', 'döviz, altın, kripto') }}">
        <link rel="canonical" href="{{ url()->current() }}">
        <link rel="icon" href="{{ $faviconUrl }}">

        <style>
            :root {
                --brand-primary: {{ setting('primary_color', '#0f766e') }};
                --brand-secondary: {{ setting('secondary_color', '#0b132b') }};
                --brand-accent: {{ setting('accent_color', '#f59e0b') }};
            }

            .responsive-mobile-only {
                display: block;
            }

            .responsive-desktop-only,
            .responsive-desktop-table {
                display: none;
            }

            @media (min-width: 768px) {
                .responsive-mobile-only {
                    display: none !important;
                }

                .responsive-desktop-only {
                    display: block !important;
                }

                .responsive-desktop-table {
                    display: table !important;
                }
            }
        </style>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @if (setting('adsense_head_code'))
            {!! setting('adsense_head_code') !!}
        @endif

        @if (setting('google_analytics'))
            {!! setting('google_analytics') !!}
        @endif

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @stack('head')
    </head>
    <body class="min-h-screen flex flex-col">
        @if ($tickerVisible)
            <div class="ticker-wrapper fixed left-0 right-0 top-0 z-50 h-9">
                <div class="ticker-label">{{ __('site.ticker') }}</div>
                <div class="ticker-track" style="animation-duration: {{ $tickerSpeed }}s;">
                    @for ($i = 0; $i < 2; $i++)
                        @foreach ($tickerItems as $item)
                            @php
                                $change = (float) ($item->change_rate ?? 0);
                                $trendClass = $change > 0 ? 'ticker-up' : ($change < 0 ? 'ticker-down' : 'ticker-flat');
                            @endphp
                            <div class="ticker-item">
                                <span class="ticker-code">{{ market_display_code($item->code) }}</span>
                                <span class="ticker-price" data-ticker-price="{{ $item->code }}">
                                    {{ format_market_value($item->effective_price, $item->code, $item->type) }}
                                </span>
                                <span class="{{ $trendClass }}" data-ticker-change="{{ $item->code }}">{{ format_change_percent($item->change_rate) }}</span>
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        @endif

        <header
            class="fixed left-0 right-0 z-40 bg-white shadow-sm"
            style="top: {{ $headerTopOffset }};"
        >
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="inline-flex shrink-0 items-center" aria-label="{{ $siteName }}">
                    <img src="{{ $logoUrl }}" width="150" alt="{{ $siteName }}" class="max-h-14 object-contain">
                </a>

                <nav class="hidden items-center gap-5 text-sm font-semibold text-slate-700 md:flex">
                    <a class="hover:text-slate-900" href="{{ route('home') }}">{{ __('site.home') }}</a>
                    <a class="hover:text-slate-900" href="{{ route('converter') }}">{{ __('site.converter') }}</a>
                    <a class="hover:text-slate-900" href="{{ route('converter.multi') }}">{{ __('site.multi_converter') }}</a>
                    <a class="hover:text-slate-900" href="{{ route('markets.currencies') }}">{{ localized_text('Döviz', 'Currencies') }}</a>
                    <a class="hover:text-slate-900" href="{{ route('markets.golds') }}">{{ localized_text('Altın', 'Gold') }}</a>
                    <a class="hover:text-slate-900" href="{{ route('markets.cryptos') }}">{{ localized_text('Kripto', 'Crypto') }}</a>
                    @foreach ($headerPages as $page)
                        <a class="hover:text-slate-900" href="{{ route('pages.show', $page->slug) }}">
                            {{ $page->localizedTitle() }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    <button
                        id="mobileMenuToggle"
                        type="button"
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 p-2 text-slate-700 md:hidden"
                        aria-label="{{ localized_text('Menüyü Aç', 'Open Menu') }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="hidden items-center gap-2 md:flex">
                        <div class="locale-switch">
                            <span class="locale-switch-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M11.5 3.2c-2.4 2.7-2.4 14.9 0 17.6m1-17.6c2.4 2.7 2.4 14.9 0 17.6" />
                                </svg>
                            </span>
                            <a
                                href="{{ route('locale.switch', 'tr') }}"
                                class="locale-switch-link {{ app()->getLocale() === 'tr' ? 'is-active' : '' }}"
                            >TR</a>
                            <a
                                href="{{ route('locale.switch', 'en') }}"
                                class="locale-switch-link {{ app()->getLocale() === 'en' ? 'is-active' : '' }}"
                            >EN</a>
                        </div>
                        @auth
                            @if (auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">
                                    {{ __('site.admin') }}
                                </a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                {{ __('site.profile') }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}" style="margin-bottom:0px !important;">
                                @csrf
                                <button type="submit" class="rounded-lg border border-rose-300 px-3 py-1.5 text-xs font-semibold text-rose-700">
                                    {{ __('site.logout') }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('register') }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                {{ localized_text('Kayıt Ol', 'Register') }}
                            </a>
                            <a href="{{ route('login') }}" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">
                                {{ __('site.login') }}
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <div id="mobileMenu" class="fixed inset-0 z-[70] -translate-x-full bg-white text-slate-900 transition-transform duration-300 ease-out md:hidden">
            <div class="flex h-16 items-center justify-between border-b border-slate-200 px-4">
                <a href="{{ route('home') }}" class="inline-flex items-center" data-mobile-menu-close>
                    <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="max-h-12 w-auto object-contain">
                </a>
                <button
                    id="mobileMenuClose"
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 p-2 text-slate-700"
                    aria-label="{{ localized_text('Menüyü Kapat', 'Close Menu') }}"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex h-[calc(100%-4rem)] flex-col overflow-y-auto p-6">
                <nav class="space-y-4 text-lg font-semibold">
                    <a href="{{ route('home') }}" class="block" data-mobile-menu-close>{{ __('site.home') }}</a>
                    <a href="{{ route('converter') }}" class="block" data-mobile-menu-close>{{ __('site.converter') }}</a>
                    <a href="{{ route('converter.multi') }}" class="block" data-mobile-menu-close>{{ __('site.multi_converter') }}</a>
                    <a href="{{ route('markets.currencies') }}" class="block" data-mobile-menu-close>{{ localized_text('Döviz', 'Currencies') }}</a>
                    <a href="{{ route('markets.golds') }}" class="block" data-mobile-menu-close>{{ localized_text('Altın', 'Gold') }}</a>
                    <a href="{{ route('markets.cryptos') }}" class="block" data-mobile-menu-close>{{ localized_text('Kripto', 'Crypto') }}</a>
                    @foreach ($headerPages as $page)
                        <a href="{{ route('pages.show', $page->slug) }}" class="block" data-mobile-menu-close>
                            {{ $page->localizedTitle() }}
                        </a>
                    @endforeach
                </nav>

                <div class="mt-8 space-y-3">
                    <div class="locale-switch locale-switch-mobile">
                        <span class="locale-switch-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M11.5 3.2c-2.4 2.7-2.4 14.9 0 17.6m1-17.6c2.4 2.7 2.4 14.9 0 17.6" />
                            </svg>
                        </span>
                        <a
                            href="{{ route('locale.switch', 'tr') }}"
                            class="locale-switch-link {{ app()->getLocale() === 'tr' ? 'is-active' : '' }}"
                            data-mobile-menu-close
                        >TR</a>
                        <a
                            href="{{ route('locale.switch', 'en') }}"
                            class="locale-switch-link {{ app()->getLocale() === 'en' ? 'is-active' : '' }}"
                            data-mobile-menu-close
                        >EN</a>
                    </div>

                    @auth
                        @if (auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="block rounded-lg bg-slate-900 px-3 py-2 text-sm font-semibold text-white" data-mobile-menu-close>
                                {{ __('site.admin') }}
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="block rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold" data-mobile-menu-close>
                            {{ __('site.profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full rounded-lg border border-rose-300 px-3 py-2 text-sm font-semibold text-rose-700">
                                {{ __('site.logout') }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('register') }}" class="block rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold" data-mobile-menu-close>
                            {{ localized_text('Kayıt Ol', 'Register') }}
                        </a>
                        <a href="{{ route('login') }}" class="block rounded-lg bg-slate-900 px-3 py-2 text-sm font-semibold text-white" data-mobile-menu-close>
                            {{ __('site.login') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <main class="mx-auto w-full max-w-7xl flex-1 {{ $mainTopClass }} px-4 pb-8 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="mt-auto border-t border-slate-200 bg-white/80 py-8">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 sm:px-6 lg:px-8">
                @if (ad_slot('footer_banner') !== '')
                    <div class="justify-items-center">{!! ad_slot('footer_banner') !!}</div>
                @endif
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-slate-500">
                        &copy; {{ now()->year }} {{ $siteName }}. {{ __('site.all_rights_reserved') }}
                    </p>
                    <div class="flex flex-wrap items-center gap-4">
                        @foreach ($footerPages as $page)
                            <a href="{{ route('pages.show', $page->slug) }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900">
                                {{ $page->localizedTitle() }}
                            </a>
                        @endforeach
                        <a href="{{ route('api.docs') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900">
                            API Dokümantasyon
                        </a>
                    </div>
                </div>
            </div>
        </footer>

        @if ($tickerVisible)
            <script>
                const tickerSymbols = @json($tickerItems->pluck('code')->unique()->values()->all());
                const liveTickerUrl = @json(route('api.live-stats'));

                function applyTickerItem(code, item) {
                    document.querySelectorAll(`[data-ticker-price="${code}"]`).forEach((node) => {
                        const price = Number(item?.price ?? 0);
                        const decimals = price >= 1000 ? 2 : (price >= 1 ? 4 : 6);
                        const formatted = new Intl.NumberFormat(@json(app()->getLocale() === 'en' ? 'en-US' : 'tr-TR'), {
                            minimumFractionDigits: decimals,
                            maximumFractionDigits: decimals,
                        }).format(price);
                        node.textContent = `${formatted} \u20BA`;
                    });

                    document.querySelectorAll(`[data-ticker-change="${code}"]`).forEach((node) => {
                        const change = Number(item?.change_rate ?? 0);
                        const sign = change > 0 ? '+' : '';
                        node.textContent = `${sign}${change.toFixed(2).replace('.', @json(app()->getLocale() === 'en' ? '.' : ','))}%`;
                        node.className = change > 0 ? 'ticker-up' : (change < 0 ? 'ticker-down' : 'ticker-flat');
                    });
                }

                async function refreshTicker() {
                    try {
                        const params = new URLSearchParams({ symbols: tickerSymbols.join(',') });
                        const response = await fetch(`${liveTickerUrl}?${params.toString()}`, {
                            headers: { 'Accept': 'application/json' },
                        });

                        if (!response.ok) return;
                        const data = await response.json();
                        Object.entries(data.highlights || {}).forEach(([code, item]) => applyTickerItem(code, item));
                    } catch (error) {
                        console.error(error);
                    }
                }

                refreshTicker();
                setInterval(refreshTicker, 60000);
            </script>
        @endif

        <script>
            (() => {
                const menu = document.getElementById('mobileMenu');
                const openButton = document.getElementById('mobileMenuToggle');
                const closeButton = document.getElementById('mobileMenuClose');
                if (!menu || !openButton || !closeButton) return;

                const closeTargets = Array.from(document.querySelectorAll('[data-mobile-menu-close]'));

                const openMenu = () => {
                    menu.classList.remove('-translate-x-full');
                    menu.classList.add('translate-x-0');
                    document.body.classList.add('overflow-hidden');
                };

                const closeMenu = () => {
                    menu.classList.add('-translate-x-full');
                    menu.classList.remove('translate-x-0');
                    document.body.classList.remove('overflow-hidden');
                };

                openButton.addEventListener('click', openMenu);
                closeButton.addEventListener('click', closeMenu);
                closeTargets.forEach((target) => target.addEventListener('click', closeMenu));

                window.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeMenu();
                    }
                });

                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 768) {
                        closeMenu();
                    }
                });
            })();
        </script>

        @stack('scripts')
    </body>
</html>


