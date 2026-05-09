<?php

namespace Database\Seeders;

use App\Models\AdSlot;
use App\Models\MarketRecord;
use App\Models\SiteSetting;
use App\Models\StaticPage;
use App\Models\User;
use App\Services\MarketDataService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $hasDemoModColumn = Schema::hasColumn('users', 'demo_mod');

        User::query()->updateOrCreate(
            ['email' => 'admin@dovizpro.local'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('Admin12345!'),
                'is_admin' => true,
                ...($hasDemoModColumn ? ['demo_mod' => null] : []),
                'api_enabled' => true,
                'api_daily_limit' => -1,
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'user@dovizpro.local'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('User12345!'),
                'is_admin' => false,
                ...($hasDemoModColumn ? ['demo_mod' => null] : []),
                'api_enabled' => true,
                'api_daily_limit' => 1000,
                'email_verified_at' => now(),
            ],
        );

        $settings = [
            'site_name' => 'Döviz Pro',
            'site_tagline_tr' => 'Canlı kur, altın ve kripto analiz platformu',
            'site_tagline_en' => 'Live FX, gold and crypto analytics platform',
            'primary_color' => '#0f766e',
            'secondary_color' => '#0b132b',
            'accent_color' => '#f59e0b',
            'seo_title_tr' => 'Döviz Pro - Canlı Döviz, Altın ve Kripto',
            'seo_title_en' => 'Doviz Pro - Live FX, Gold and Crypto',
            'seo_description_tr' => 'Anlık döviz, altın ve kripto fiyatları, grafikler ve çeviriciler.',
            'seo_description_en' => 'Live FX, gold and crypto prices with charts and converters.',
            'seo_keywords' => 'döviz, kur, altın, btc, kripto, çevirici',

            // Homepage design defaults
            'home_hero_badge_tr' => 'Canlı Piyasa Akışı',
            'home_hero_badge_en' => 'Live Market Flow',
            'home_hero_title_tr' => 'Tüm Piyasaları Tek Ekranda Takip Edin',
            'home_hero_title_en' => 'Track All Markets in One Screen',
            'home_hero_subtitle_tr' => 'Döviz, altın ve kripto varlıkları saatlik güncellenen veri akışı ile izleyin.',
            'home_hero_subtitle_en' => 'Monitor FX, gold and crypto assets with hourly refreshed market data.',
            'home_chart_title_tr' => 'Fiyat Trendi',
            'home_chart_title_en' => 'Price Trend',
            'home_currencies_title_tr' => 'Döviz Kurları',
            'home_currencies_title_en' => 'FX Rates',
            'home_golds_title_tr' => 'Altın Fiyatları',
            'home_golds_title_en' => 'Gold Prices',
            'home_cryptos_title_tr' => 'Kripto Piyasası',
            'home_cryptos_title_en' => 'Crypto Market',
            'home_ticker_symbols' => 'USD,EUR,GBP,CHF,GRA,HAS,BTC,ETH',
            'home_ticker_speed' => '65',
            'home_ticker_enabled' => '1',
            'home_enable_chart' => '1',
            'home_enable_tables' => '1',
            'home_table_limit' => '14',
            'home_hero_style' => 'modern',
            'api_enabled' => '1',
            'demo_mode' => '0',
            'api_docs_enabled' => '1',
            'api_default_daily_limit' => '1000',
            'api_rate_limit_per_minute' => '60',
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        $adSlots = [
            ['slot_key' => 'home_top', 'title' => 'Anasayfa Üst', 'description' => 'Anasayfa hero altı reklam alanı'],
            ['slot_key' => 'home_middle', 'title' => 'Anasayfa Orta', 'description' => 'Anasayfa orta bölüm reklam alanı'],
            ['slot_key' => 'converter_top', 'title' => 'Çevirici Üst', 'description' => 'Çevirici sayfası reklam alanı'],
            ['slot_key' => 'page_sidebar', 'title' => 'Bilgi Sayfası', 'description' => 'Bilgi sayfalarında gösterilir'],
            ['slot_key' => 'footer_banner', 'title' => 'Footer Banner', 'description' => 'Tüm sayfalarda en alt reklam alanı'],
        ];

        foreach ($adSlots as $slot) {
            AdSlot::query()->updateOrCreate(
                ['slot_key' => $slot['slot_key']],
                [
                    'title' => $slot['title'],
                    'description' => $slot['description'],
                    'is_active' => false,
                    'html_code' => null,
                ],
            );
        }

        $pages = [
            [
                'slug' => 'hakkimizda',
                'title_tr' => 'Hakkımızda',
                'title_en' => 'About Us',
                'body_tr' => 'Döviz Pro, kur ve emtia piyasalarını tek panelde sunmak için geliştirildi.',
                'body_en' => 'Doviz Pro is built to provide FX and commodity data in a single dashboard.',
                'sort_order' => 1,
            ],
            [
                'slug' => 'kvkk',
                'title_tr' => 'KVKK ve Gizlilik',
                'title_en' => 'Privacy Policy',
                'body_tr' => 'Kullanıcı verileri yalnızca hizmet kalitesini artırmak amacıyla işlenir.',
                'body_en' => 'User data is processed only for improving service quality.',
                'sort_order' => 2,
            ],
            [
                'slug' => 'kullanim-kosullari',
                'title_tr' => 'Kullanım Koşulları',
                'title_en' => 'Terms of Service',
                'body_tr' => 'Sitedeki veriler bilgilendirme amaçlıdır, yatırım tavsiyesi değildir.',
                'body_en' => 'All content is for informational purposes and not investment advice.',
                'sort_order' => 3,
            ],
        ];

        foreach ($pages as $page) {
            StaticPage::query()->updateOrCreate(
                ['slug' => $page['slug']],
                $page + [
                    'is_active' => true,
                    'meta_title_tr' => $page['title_tr'],
                    'meta_title_en' => $page['title_en'],
                    'meta_description_tr' => $page['body_tr'],
                    'meta_description_en' => $page['body_en'],
                ],
            );
        }

        if (MarketRecord::query()->doesntExist()) {
            try {
                app(MarketDataService::class)->pullAndStore();
            } catch (\Throwable $exception) {
                report($exception);
            }
        }
    }
}
