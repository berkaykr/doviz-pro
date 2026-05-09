<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? localized_text('Yönetim Paneli', 'Admin Panel') }} | {{ setting('site_name', config('app.name')) }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            [x-cloak]{display:none !important;}

            .admin-layout-shell {
                display: block;
            }

            .admin-layout-sidebar {
                display: none;
            }

            .admin-mobile-toggle {
                display: inline-flex;
            }

            .admin-mobile-drawer {
                display: block;
            }

            .responsive-mobile-only {
                display: block;
            }

            .responsive-desktop-only,
            .responsive-desktop-table {
                display: none;
            }

            @media (min-width: 768px) {
                .admin-layout-shell {
                    display: grid;
                    grid-template-columns: 290px minmax(0, 1fr);
                    gap: 1rem;
                    align-items: start;
                }

                .admin-layout-main {
                    order: 2;
                    min-width: 0;
                }

                .admin-layout-sidebar {
                    order: 1;
                    display: flex;
                    flex-direction: column;
                    position: sticky;
                    top: 1rem;
                    height: calc(100vh - 2rem);
                }

                .admin-mobile-toggle {
                    display: none !important;
                }

                .admin-mobile-drawer {
                    display: none !important;
                }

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
        @stack('head')
    </head>
    <body
        x-data="{ mobileNavOpen: false }"
        x-on:keydown.escape.window="mobileNavOpen = false"
        x-on:resize.window="if (window.innerWidth >= 768) mobileNavOpen = false"
        :class="mobileNavOpen ? 'overflow-hidden' : ''"
        class="min-h-screen bg-slate-100"
    >
        @php
            $navItems = [
                [
                    'route' => 'admin.dashboard',
                    'active' => 'admin.dashboard',
                    'label' => localized_text('Genel Durum', 'Overview'),
                    'icon' => 'home',
                ],
                [
                    'route' => 'admin.quotes.index',
                    'active' => 'admin.quotes.*',
                    'label' => localized_text('Kurlar ve Veriler', 'Rates and Data'),
                    'icon' => 'chart',
                ],
                [
                    'route' => 'admin.pages.index',
                    'active' => 'admin.pages.*',
                    'label' => localized_text('Bilgi Sayfaları', 'Info Pages'),
                    'icon' => 'page',
                ],
                [
                    'route' => 'admin.ads.index',
                    'active' => 'admin.ads.*',
                    'label' => localized_text('Reklam Alanları', 'Ad Slots'),
                    'icon' => 'ads',
                ],
                [
                    'route' => 'admin.api.index',
                    'active' => 'admin.api.*',
                    'label' => localized_text('API Yönetimi', 'API Management'),
                    'icon' => 'api',
                ],
                [
                    'route' => 'admin.users.index',
                    'active' => 'admin.users.*',
                    'label' => localized_text('Kullanıcılar', 'Users'),
                    'icon' => 'users',
                ],
                [
                    'route' => 'admin.settings.edit',
                    'active' => 'admin.settings.*',
                    'label' => localized_text('Site ve SEO Ayarları', 'Site and SEO Settings'),
                    'icon' => 'settings',
                ],
            ];
        @endphp

        <div class="pointer-events-none fixed inset-0 -z-10 bg-[linear-gradient(180deg,#f8fafc_0%,#eef2f7_100%)]"></div>

        <div class="mx-auto max-w-[1760px] p-3 sm:p-4 lg:p-6">
            <div class="grid gap-4 admin-layout-shell">
                <section class="min-w-0 admin-layout-main">
                    <header class="mb-4 rounded-2xl border border-slate-200 bg-white px-3 py-3 shadow-sm sm:px-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="mobileNavOpen = true"
                                    class="admin-mobile-toggle h-10 w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-700 shadow-sm"
                                    aria-label="{{ localized_text('Menüyü aç', 'Open menu') }}"
                                >
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                    </svg>
                                </button>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Yönetim', 'Admin') }}</p>
                                    <p class="text-base font-extrabold text-slate-800 sm:text-lg">{{ localized_text('Kontrol Merkezi', 'Control Center') }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2">
                                <a
                                    href="{{ route('locale.switch', 'tr') }}"
                                    class="rounded-lg border px-2 py-1 text-xs font-semibold {{ app()->getLocale() === 'tr' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 bg-white text-slate-700' }}"
                                >TR</a>
                                <a
                                    href="{{ route('locale.switch', 'en') }}"
                                    class="rounded-lg border px-2 py-1 text-xs font-semibold {{ app()->getLocale() === 'en' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 bg-white text-slate-700' }}"
                                >EN</a>
                                <span class="hidden rounded-lg bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700 sm:inline-flex">
                                    {{ auth()->user()->name }}
                                </span>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-rose-300 bg-white px-3 py-2 text-xs font-semibold text-rose-700 sm:text-sm">
                                        {{ __('site.logout') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </header>

                    <main class="space-y-4 pb-8">
                        @if (session('status'))
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @yield('content')
                    </main>
                </section>

                <aside class="admin-layout-sidebar rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <a href="{{ route('admin.dashboard') }}" class="mb-6 block">
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-500">{{ localized_text('Yönetim', 'Admin') }}</p>
                        <p class="mt-1 text-2xl font-extrabold text-indigo-700">{{ setting('site_name', config('app.name')) }}</p>
                    </a>

                    <nav class="space-y-1.5 text-sm font-semibold">
                        @foreach ($navItems as $item)
                            @php
                                $isActive = request()->routeIs($item['active']);
                            @endphp
                            <a
                                href="{{ route($item['route']) }}"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 transition {{ $isActive ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-100' }}"
                            >
                                @switch($item['icon'])
                                    @case('home')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11.5L12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8.5z"/></svg>
                                        @break
                                    @case('chart')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M6 16l3-5 4 3 5-8"/></svg>
                                        @break
                                    @case('page')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h8l4 4v14H7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 3v5h5"/></svg>
                                        @break
                                    @case('ads')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 15h1M12 15h4M8 11h8"/></svg>
                                        @break
                                    @case('api')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8v8H8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 8h2M18 8h2M4 12h2M18 12h2M4 16h2M18 16h2"/></svg>
                                        @break
                                    @case('users')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 00-3-3.87"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 010 7.75"/></svg>
                                        @break
                                    @case('settings')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8a4 4 0 100 8 4 4 0 000-8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h2m14 0h2M12 3v2m0 14v2M5.6 5.6l1.4 1.4m10 10l1.4 1.4M18.4 5.6L17 7m-10 10l-1.4 1.4"/></svg>
                                        @break
                                @endswitch
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach

                        <a href="{{ route('home') }}" class="mt-3 flex items-center gap-3 rounded-xl border border-slate-300 px-3 py-2.5 text-slate-700 transition hover:bg-slate-100">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18M12 3a15 15 0 010 18M12 3a15 15 0 000 18"/></svg>
                            <span>{{ localized_text('Siteye Dön', 'Back to Site') }}</span>
                        </a>
                    </nav>

                    <div class="mt-auto rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs uppercase tracking-[0.14em] text-slate-500">{{ localized_text('Hesap', 'Account') }}</p>
                        <p class="mt-2 text-sm font-bold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                </aside>
            </div>
        </div>

        <aside
            x-cloak
            x-show="mobileNavOpen"
            x-transition.opacity.duration.200ms
            class="admin-mobile-drawer fixed inset-0 z-50"
            aria-modal="true"
            role="dialog"
        >
            <div class="absolute inset-0 bg-slate-950/60" @click="mobileNavOpen = false"></div>

            <div
                x-show="mobileNavOpen"
                x-transition:enter="transform transition ease-out duration-300"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="relative ml-auto flex h-full w-full max-w-none flex-col bg-white text-slate-900 shadow-2xl"
            >
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.18em] text-slate-500">{{ localized_text('Yönetim', 'Admin') }}</p>
                        <p class="text-xl font-extrabold text-indigo-700">{{ setting('site_name', config('app.name')) }}</p>
                    </div>
                    <button
                        type="button"
                        @click="mobileNavOpen = false"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 text-slate-700"
                        aria-label="{{ localized_text('Menüyü kapat', 'Close menu') }}"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M6 18L18 6"/>
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 space-y-2 overflow-y-auto px-5 py-5 text-base font-semibold">
                    @foreach ($navItems as $item)
                        @php
                            $isActive = request()->routeIs($item['active']);
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @click="mobileNavOpen = false"
                            class="flex items-center gap-3 rounded-2xl px-4 py-3 transition {{ $isActive ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}"
                        >
                            @switch($item['icon'])
                                @case('home')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11.5L12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-8.5z"/></svg>
                                    @break
                                @case('chart')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M6 16l3-5 4 3 5-8"/></svg>
                                    @break
                                @case('page')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3h8l4 4v14H7z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 3v5h5"/></svg>
                                    @break
                                @case('ads')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 15h1M12 15h4M8 11h8"/></svg>
                                    @break
                                @case('api')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8v8H8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 8h2M18 8h2M4 12h2M18 12h2M4 16h2M18 16h2"/></svg>
                                    @break
                                @case('users')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 21v-2a4 4 0 00-3-3.87"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 010 7.75"/></svg>
                                    @break
                                @case('settings')
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8a4 4 0 100 8 4 4 0 000-8z"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h2m14 0h2M12 3v2m0 14v2M5.6 5.6l1.4 1.4m10 10l1.4 1.4M18.4 5.6L17 7m-10 10l-1.4 1.4"/></svg>
                                    @break
                            @endswitch
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach

                    <a
                        href="{{ route('home') }}"
                        @click="mobileNavOpen = false"
                        class="flex items-center gap-3 rounded-2xl border border-slate-300 px-4 py-3 text-slate-700 transition hover:bg-slate-100"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 12h18M12 3a15 15 0 010 18M12 3a15 15 0 000 18"/></svg>
                        <span>{{ localized_text('Siteye Dön', 'Back to Site') }}</span>
                    </a>
                </nav>

                <div class="space-y-3 border-t border-slate-200 px-5 py-5">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <a
                            href="{{ route('locale.switch', 'tr') }}"
                            class="rounded-xl border px-3 py-2 text-center text-xs font-semibold {{ app()->getLocale() === 'tr' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 text-slate-700' }}"
                        >TR</a>
                        <a
                            href="{{ route('locale.switch', 'en') }}"
                            class="rounded-xl border px-3 py-2 text-center text-xs font-semibold {{ app()->getLocale() === 'en' ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-300 text-slate-700' }}"
                        >EN</a>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-rose-300 bg-white px-4 py-2 text-sm font-bold text-rose-700">
                            {{ __('site.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        @stack('scripts')
    </body>
</html>
