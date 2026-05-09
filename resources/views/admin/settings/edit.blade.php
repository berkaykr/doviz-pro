@extends('layouts.admin')

@section('content')
    @php
        $logoPath = $settings['logo_path'] ?? null;
        $faviconPath = $settings['favicon_path'] ?? null;
        $canManageDemoMode = (bool) ($canManageDemoMode ?? false);
        $demoModeActive = (bool) ($demoModeActive ?? false);
    @endphp

    <section class="mb-6">
        <h1 class="section-title">{{ localized_text('Site ve SEO Ayarları', 'Site and SEO Settings') }}</h1>
        <p class="mt-2 text-sm text-slate-600">
            {{ localized_text('Site renkleri, logo/favicon, meta alanları ve anasayfa tasarım ayarları buradan yönetilir.', 'Manage colors, logo/favicon, meta fields and homepage design settings.') }}
        </p>
    </section>


    @if ($canManageDemoMode)
        <section class="mb-6 rounded-3xl border border-amber-300 bg-amber-50 p-6 shadow-sm">
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-900">{{ localized_text('Demo Modu', 'Demo Mode') }}</h2>
                <p class="mt-1 text-sm text-slate-700">
                    {{ localized_text('Bu alanı sadece demo_mod yetkisi olan kullanıcılar görebilir ve güncelleyebilir.', 'Only users with demo_mod permission can view and update this field.') }}
                </p>
            </div>

            <form method="POST" action="{{ route('admin.settings.demo-mode.update') }}" class="flex flex-wrap items-center gap-3">
                @csrf
                @method('PUT')
                <label class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="demo_mode" value="1" @checked($demoModeActive) class="rounded border-slate-300">
                    {{ localized_text('Demo modu aktif', 'Enable demo mode') }}
                </label>
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                    {{ localized_text('Demo Modunu Güncelle', 'Update Demo Mode') }}
                </button>
            </form>
        </section>
    @endif

    @if ($demoModeActive)
        <section class="mb-6 rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">
            {{ localized_text('Demo mod aktif: Yönetim panelindeki tüm ayar değişiklikleri kilitlidir.', 'Demo mode is active: all admin setting changes are locked.') }}
        </section>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6 {{ $demoModeActive ? 'pointer-events-none opacity-60 select-none' : '' }}">
        @csrf
        @method('PUT')

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">{{ localized_text('Genel Ayarlar', 'General Settings') }}</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Site Adı</label>
                    <input name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Tagline (TR)</label>
                    <input name="site_tagline_tr" value="{{ old('site_tagline_tr', $settings['site_tagline_tr'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Tagline (EN)</label>
                    <input name="site_tagline_en" value="{{ old('site_tagline_en', $settings['site_tagline_en'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">{{ localized_text('Renk ve Marka', 'Color and Branding') }}</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Primary Color</label>
                    <input name="primary_color" value="{{ old('primary_color', $settings['primary_color'] ?? '#0f766e') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Secondary Color</label>
                    <input name="secondary_color" value="{{ old('secondary_color', $settings['secondary_color'] ?? '#0b132b') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Accent Color</label>
                    <input name="accent_color" value="{{ old('accent_color', $settings['accent_color'] ?? '#f59e0b') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
            </div>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Logo</label>
                    <input type="file" name="logo" class="w-full rounded-xl border-slate-300 text-sm">
                    @if ($logoPath)
                        <img src="{{ asset('storage/'.$logoPath) }}" alt="Logo" class="mt-3 h-16 w-16 rounded-lg border border-slate-200 object-cover">
                    @endif
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Favicon</label>
                    <input type="file" name="favicon" class="w-full rounded-xl border-slate-300 text-sm">
                    @if ($faviconPath)
                        <img src="{{ asset('storage/'.$faviconPath) }}" alt="Favicon" class="mt-3 h-10 w-10 rounded-lg border border-slate-200 object-cover">
                    @endif
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">{{ localized_text('SEO Ayarları', 'SEO Settings') }}</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">SEO Title (TR)</label>
                    <input name="seo_title_tr" value="{{ old('seo_title_tr', $settings['seo_title_tr'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">SEO Title (EN)</label>
                    <input name="seo_title_en" value="{{ old('seo_title_en', $settings['seo_title_en'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">SEO Description (TR)</label>
                    <textarea name="seo_description_tr" rows="3" class="w-full rounded-xl border-slate-300 text-sm">{{ old('seo_description_tr', $settings['seo_description_tr'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">SEO Description (EN)</label>
                    <textarea name="seo_description_en" rows="3" class="w-full rounded-xl border-slate-300 text-sm">{{ old('seo_description_en', $settings['seo_description_en'] ?? '') }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">SEO Keywords</label>
                    <input name="seo_keywords" value="{{ old('seo_keywords', $settings['seo_keywords'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">{{ localized_text('Anasayfa Tasarım Ayarları', 'Homepage Design Settings') }}</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Badge (TR)</label>
                    <input name="home_hero_badge_tr" value="{{ old('home_hero_badge_tr', $settings['home_hero_badge_tr'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Badge (EN)</label>
                    <input name="home_hero_badge_en" value="{{ old('home_hero_badge_en', $settings['home_hero_badge_en'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Hero Başlık (TR)</label>
                    <input name="home_hero_title_tr" value="{{ old('home_hero_title_tr', $settings['home_hero_title_tr'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Hero Başlık (EN)</label>
                    <input name="home_hero_title_en" value="{{ old('home_hero_title_en', $settings['home_hero_title_en'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Hero Açıklama (TR)</label>
                    <textarea name="home_hero_subtitle_tr" rows="3" class="w-full rounded-xl border-slate-300 text-sm">{{ old('home_hero_subtitle_tr', $settings['home_hero_subtitle_tr'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Hero Açıklama (EN)</label>
                    <textarea name="home_hero_subtitle_en" rows="3" class="w-full rounded-xl border-slate-300 text-sm">{{ old('home_hero_subtitle_en', $settings['home_hero_subtitle_en'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Grafik Başlığı (TR)</label>
                    <input name="home_chart_title_tr" value="{{ old('home_chart_title_tr', $settings['home_chart_title_tr'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Grafik Başlığı (EN)</label>
                    <input name="home_chart_title_en" value="{{ old('home_chart_title_en', $settings['home_chart_title_en'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Döviz Tablo Başlığı (TR)</label>
                    <input name="home_currencies_title_tr" value="{{ old('home_currencies_title_tr', $settings['home_currencies_title_tr'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Döviz Tablo Başlığı (EN)</label>
                    <input name="home_currencies_title_en" value="{{ old('home_currencies_title_en', $settings['home_currencies_title_en'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Altın Tablo Başlığı (TR)</label>
                    <input name="home_golds_title_tr" value="{{ old('home_golds_title_tr', $settings['home_golds_title_tr'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Altın Tablo Başlığı (EN)</label>
                    <input name="home_golds_title_en" value="{{ old('home_golds_title_en', $settings['home_golds_title_en'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Kripto Tablo Başlığı (TR)</label>
                    <input name="home_cryptos_title_tr" value="{{ old('home_cryptos_title_tr', $settings['home_cryptos_title_tr'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Kripto Tablo Başlığı (EN)</label>
                    <input name="home_cryptos_title_en" value="{{ old('home_cryptos_title_en', $settings['home_cryptos_title_en'] ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Ticker Sembolleri</label>
                    <input name="home_ticker_symbols" value="{{ old('home_ticker_symbols', $settings['home_ticker_symbols'] ?? 'USD,EUR,GBP,GRA,HAS,BTC,ETH') }}" class="w-full rounded-xl border-slate-300 text-sm">
                    <p class="mt-1 text-xs text-slate-500">Örnek: USD,EUR,GBP,GRA,HAS,BTC,ETH</p>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Ticker Hızı (sn)</label>
                    <input type="number" min="20" max="180" name="home_ticker_speed" value="{{ old('home_ticker_speed', $settings['home_ticker_speed'] ?? 65) }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Tablo Kayıt Limiti</label>
                    <input type="number" min="6" max="30" name="home_table_limit" value="{{ old('home_table_limit', $settings['home_table_limit'] ?? 14) }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Hero Stili</label>
                    <select name="home_hero_style" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="modern" @selected(old('home_hero_style', $settings['home_hero_style'] ?? 'modern') === 'modern')>Modern</option>
                        <option value="contrast" @selected(old('home_hero_style', $settings['home_hero_style'] ?? 'modern') === 'contrast')>Contrast</option>
                        <option value="minimal" @selected(old('home_hero_style', $settings['home_hero_style'] ?? 'modern') === 'minimal')>Minimal</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 grid gap-3 md:grid-cols-3">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="home_ticker_enabled" value="1" @checked(old('home_ticker_enabled', $settings['home_ticker_enabled'] ?? '1') === '1') class="rounded border-slate-300">
                    Ticker aktif
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="home_enable_chart" value="1" @checked(old('home_enable_chart', $settings['home_enable_chart'] ?? '1') === '1') class="rounded border-slate-300">
                    Grafik bölümü aktif
                </label>
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="home_enable_tables" value="1" @checked(old('home_enable_tables', $settings['home_enable_tables'] ?? '1') === '1') class="rounded border-slate-300">
                    Tablolar aktif
                </label>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900">{{ localized_text('Script Alanları', 'Script Fields') }}</h2>
            <div class="mt-4 grid gap-4">
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Adsense Head Kodu</label>
                    <textarea name="adsense_head_code" rows="5" class="w-full rounded-xl border-slate-300 font-mono text-xs">{{ old('adsense_head_code', $settings['adsense_head_code'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">Google Analytics Kodu</label>
                    <textarea name="google_analytics" rows="5" class="w-full rounded-xl border-slate-300 font-mono text-xs">{{ old('google_analytics', $settings['google_analytics'] ?? '') }}</textarea>
                </div>
            </div>
        </section>

        <div>
            <button type="submit" @disabled($demoModeActive) class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-50">
                {{ localized_text('Ayarları Kaydet', 'Save Settings') }}
            </button>
        </div>
    </form>
@endsection
