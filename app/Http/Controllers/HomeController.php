<?php

namespace App\Http\Controllers;

use App\Models\MarketRecord;
use App\Services\MarketDataService;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(MarketDataService $marketDataService): View
    {
        if (! Schema::hasTable('market_records')) {
            return view('home', [
                'latestRecords' => collect(),
                'currencies' => collect(),
                'golds' => collect(),
                'cryptos' => collect(),
                'chartSymbols' => collect(),
                'heroCards' => collect(),
                'latestFetchedAt' => null,
                'tableLimit' => 14,
                'showChart' => true,
                'showTables' => true,
                'heroStyle' => 'modern',
            ]);
        }

        if (MarketRecord::query()->doesntExist()) {
            try {
                $marketDataService->pullAndStore();
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        $latestRecords = MarketRecord::query()
            ->latestSnapshot()
            ->orderBy('type')
            ->orderBy('code')
            ->get();

        $tableLimit = (int) setting('home_table_limit', 14);
        $tableLimit = max(6, min(30, $tableLimit));

        $currencies = $latestRecords
            ->where('type', 'Currency')
            ->take($tableLimit)
            ->values();

        $golds = $latestRecords
            ->filter(fn (MarketRecord $record): bool => in_array($record->type, ['Gold', 'Platinum', 'Palladium'], true))
            ->take($tableLimit)
            ->values();

        $cryptos = $latestRecords
            ->where('type', 'CryptoCurrency')
            ->take($tableLimit)
            ->values();

        $chartSymbols = $latestRecords
            ->whereIn('code', ['USD', 'EUR', 'GBP', 'GRA', 'HAS', 'BTC', 'ETH'])
            ->pluck('code')
            ->values();

        $heroCardConfig = collect([
            ['key' => 'usd', 'code' => 'USD', 'title_tr' => 'Dolar', 'title_en' => 'Dollar'],
            ['key' => 'eur', 'code' => 'EUR', 'title_tr' => 'Euro', 'title_en' => 'Euro'],
            ['key' => 'pound', 'code' => 'GBP', 'title_tr' => 'Pound', 'title_en' => 'Pound'],
            ['key' => 'sterling', 'code' => 'GBP', 'title_tr' => 'Sterlin', 'title_en' => 'Sterling'],
        ]);

        $heroCards = $heroCardConfig
            ->map(function (array $item) use ($latestRecords): array {
                $record = $latestRecords->firstWhere('code', $item['code']);

                return [
                    'key' => $item['key'],
                    'code' => $item['code'],
                    'title' => app()->getLocale() === 'en' ? $item['title_en'] : $item['title_tr'],
                    'price' => $record?->effective_price,
                    'change_rate' => $record?->change_rate,
                ];
            })
            ->values();

        return view('home', [
            'latestRecords' => $latestRecords,
            'currencies' => $currencies,
            'golds' => $golds,
            'cryptos' => $cryptos,
            'chartSymbols' => $chartSymbols,
            'heroCards' => $heroCards,
            'latestFetchedAt' => $latestRecords->sortByDesc('fetched_at')->first()?->fetched_at_istanbul,
            'tableLimit' => $tableLimit,
            'showChart' => setting('home_enable_chart', '1') === '1',
            'showTables' => setting('home_enable_tables', '1') === '1',
            'heroStyle' => setting('home_hero_style', 'modern'),
        ]);
    }
}
