<?php

namespace App\Providers;

use App\Models\MarketRecord;
use App\Models\StaticPage;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view): void {
            try {
                if (! Schema::hasTable('site_settings') || ! Schema::hasTable('static_pages')) {
                    $view->with('globalSettings', []);
                    $view->with('navigationPages', collect());
                    $view->with('headerPages', collect());
                    $view->with('footerPages', collect());
                    $view->with('tickerItems', collect());

                    return;
                }

                $settings = SiteSetting::allAsKeyValue();

                $allPages = StaticPage::query()
                    ->active()
                    ->orderBy('sort_order')
                    ->get();

                $view->with('navigationPages', $allPages);
                $view->with(
                    'headerPages',
                    $allPages
                        ->filter(fn (StaticPage $page): bool => $page->menu_position !== 'footer')
                        ->values(),
                );
                $view->with(
                    'footerPages',
                    $allPages
                        ->filter(fn (StaticPage $page): bool => $page->menu_position === 'footer')
                        ->values(),
                );
                $view->with('globalSettings', $settings);

                $tickerItems = collect();
                $tickerEnabled = ($settings['home_ticker_enabled'] ?? '1') === '1';

                if ($tickerEnabled && Schema::hasTable('market_records')) {
                    $symbolList = collect(explode(',', (string) ($settings['home_ticker_symbols'] ?? 'USD,EUR,GBP,GRA,HAS,BTC,ETH')))
                        ->map(fn (string $symbol): string => strtoupper(trim($symbol)))
                        ->filter()
                        ->values();

                    if ($symbolList->isNotEmpty()) {
                        $items = MarketRecord::query()
                            ->latestSnapshot($symbolList->all())
                            ->get()
                            ->sortBy(function (MarketRecord $record) use ($symbolList): int {
                                $index = $symbolList->search($record->code);

                                return $index === false ? PHP_INT_MAX : (int) $index;
                            })
                            ->values();

                        $tickerItems = $items;
                    }
                }

                $view->with('tickerItems', $tickerItems);
            } catch (\Throwable) {
                $view->with('globalSettings', []);
                $view->with('navigationPages', collect());
                $view->with('headerPages', collect());
                $view->with('footerPages', collect());
                $view->with('tickerItems', collect());
            }
        });
    }
}
