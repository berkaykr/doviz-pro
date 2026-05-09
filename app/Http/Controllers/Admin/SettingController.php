<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $canManageDemoMode = Schema::hasColumn('users', 'demo_mod') && (bool) ($user?->demo_mod);
        $demoModeActive = setting('demo_mode', '0') === '1';

        return view('admin.settings.edit', [
            'settings' => SiteSetting::allAsKeyValue(),
            'canManageDemoMode' => $canManageDemoMode,
            'demoModeActive' => $demoModeActive,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        if (setting('demo_mode', '0') === '1') {
            return back()->withErrors([
                'settings' => localized_text(
                    'Demo mod aktifken yönetim panelindeki ayarlar değiştirilemez.',
                    'Admin settings cannot be changed while demo mode is enabled.',
                ),
            ]);
        }

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'site_tagline_tr' => ['nullable', 'string', 'max:255'],
            'site_tagline_en' => ['nullable', 'string', 'max:255'],
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'seo_title_tr' => ['nullable', 'string', 'max:160'],
            'seo_title_en' => ['nullable', 'string', 'max:160'],
            'seo_description_tr' => ['nullable', 'string', 'max:255'],
            'seo_description_en' => ['nullable', 'string', 'max:255'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
            'adsense_head_code' => ['nullable', 'string'],
            'google_analytics' => ['nullable', 'string'],

            // Homepage design settings
            'home_hero_badge_tr' => ['nullable', 'string', 'max:120'],
            'home_hero_badge_en' => ['nullable', 'string', 'max:120'],
            'home_hero_title_tr' => ['nullable', 'string', 'max:200'],
            'home_hero_title_en' => ['nullable', 'string', 'max:200'],
            'home_hero_subtitle_tr' => ['nullable', 'string', 'max:500'],
            'home_hero_subtitle_en' => ['nullable', 'string', 'max:500'],
            'home_chart_title_tr' => ['nullable', 'string', 'max:160'],
            'home_chart_title_en' => ['nullable', 'string', 'max:160'],
            'home_currencies_title_tr' => ['nullable', 'string', 'max:120'],
            'home_currencies_title_en' => ['nullable', 'string', 'max:120'],
            'home_golds_title_tr' => ['nullable', 'string', 'max:120'],
            'home_golds_title_en' => ['nullable', 'string', 'max:120'],
            'home_cryptos_title_tr' => ['nullable', 'string', 'max:120'],
            'home_cryptos_title_en' => ['nullable', 'string', 'max:120'],
            'home_ticker_symbols' => ['nullable', 'string', 'max:255'],
            'home_ticker_speed' => ['nullable', 'integer', 'min:20', 'max:180'],
            'home_table_limit' => ['nullable', 'integer', 'min:6', 'max:30'],
            'home_hero_style' => ['nullable', 'in:modern,contrast,minimal'],

            'logo' => ['nullable', 'file', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,svg,webp', 'max:1024'],
        ]);

        $settingKeys = [
            'site_name',
            'site_tagline_tr',
            'site_tagline_en',
            'primary_color',
            'secondary_color',
            'accent_color',
            'seo_title_tr',
            'seo_title_en',
            'seo_description_tr',
            'seo_description_en',
            'seo_keywords',
            'adsense_head_code',
            'google_analytics',
            'home_hero_badge_tr',
            'home_hero_badge_en',
            'home_hero_title_tr',
            'home_hero_title_en',
            'home_hero_subtitle_tr',
            'home_hero_subtitle_en',
            'home_chart_title_tr',
            'home_chart_title_en',
            'home_currencies_title_tr',
            'home_currencies_title_en',
            'home_golds_title_tr',
            'home_golds_title_en',
            'home_cryptos_title_tr',
            'home_cryptos_title_en',
            'home_ticker_symbols',
            'home_ticker_speed',
            'home_table_limit',
            'home_hero_style',
        ];

        foreach ($settingKeys as $key) {
            SiteSetting::setValue($key, $data[$key] ?? null, 'appearance');
        }

        foreach (['home_ticker_enabled', 'home_enable_chart', 'home_enable_tables'] as $key) {
            SiteSetting::setValue($key, $request->boolean($key) ? '1' : '0', 'appearance');
        }

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('branding', 'public');
            SiteSetting::setValue('logo_path', $logoPath, 'branding');
        }

        if ($request->hasFile('favicon')) {
            $faviconPath = $request->file('favicon')->store('branding', 'public');
            SiteSetting::setValue('favicon_path', $faviconPath, 'branding');
        }

        SiteSetting::clearCache();

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', localized_text('Ayarlar güncellendi.', 'Settings updated.'));
    }

    public function updateDemoMode(Request $request): RedirectResponse
    {
        $user = $request->user();
        $canManageDemoMode = Schema::hasColumn('users', 'demo_mod') && (bool) ($user?->demo_mod);

        if (! $canManageDemoMode) {
            abort(403);
        }

        SiteSetting::setValue('demo_mode', $request->boolean('demo_mode') ? '1' : '0', 'system');
        SiteSetting::clearCache();

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', localized_text('Demo modu güncellendi.', 'Demo mode has been updated.'));
    }
}
