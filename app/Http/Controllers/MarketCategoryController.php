<?php

namespace App\Http\Controllers;

use App\Models\MarketRecord;
use App\Services\MarketDataService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MarketCategoryController extends Controller
{
    public function currencies(MarketDataService $marketDataService): View
    {
        return $this->renderCategoryPage(
            $marketDataService,
            ['Currency'],
            [
                'key' => 'currency',
                'title_tr' => 'Döviz Piyasası',
                'title_en' => 'Currency Market',
                'subtitle_tr' => 'Global para birimlerinin anlık fiyat değişimlerini ve güç dengesini tek ekranda izleyin.',
                'subtitle_en' => 'Track live FX price changes and market strength in one focused dashboard.',
                'badge_tr' => 'Döviz İstatistik',
                'badge_en' => 'FX Insights',
                'gradient' => 'from-emerald-600 via-teal-700 to-cyan-900',
                'chip' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                'chart_color' => '#059669',
                'preferred_symbols' => ['USD', 'EUR', 'GBP', 'CHF', 'JPY', 'SAR', 'AED', 'RUB'],
                'route_name' => 'markets.currencies',
                'ad_slot_top' => 'markets_currencies_top',
            ],
        );
    }

    public function golds(MarketDataService $marketDataService): View
    {
        return $this->renderCategoryPage(
            $marketDataService,
            ['Gold', 'Platinum', 'Palladium'],
            [
                'key' => 'gold',
                'title_tr' => 'Altın Piyasası',
                'title_en' => 'Gold Market',
                'subtitle_tr' => 'Gram, çeyrek, ons ve değerli metallerin performansını detaylı istatistiklerle görüntüleyin.',
                'subtitle_en' => 'Follow gram, quarter, ounce and precious metal performance with rich statistics.',
                'badge_tr' => 'Altın İstatistik',
                'badge_en' => 'Gold Insights',
                'gradient' => 'from-amber-500 via-orange-600 to-rose-800',
                'chip' => 'text-amber-700 bg-amber-50 border-amber-200',
                'chart_color' => '#d97706',
                'preferred_symbols' => ['GRA', 'HAS', 'CEYREKALTIN', 'YARIMALTIN', 'TAMALTIN', 'ONS', 'GUMUS', 'GPL', 'PAL'],
                'route_name' => 'markets.golds',
                'ad_slot_top' => 'markets_golds_top',
            ],
        );
    }

    public function cryptos(MarketDataService $marketDataService): View
    {
        return $this->renderCategoryPage(
            $marketDataService,
            ['CryptoCurrency'],
            [
                'key' => 'crypto',
                'title_tr' => 'Kripto Piyasası',
                'title_en' => 'Crypto Market',
                'subtitle_tr' => 'Öne çıkan kripto varlıkların volatilitesini, momentumunu ve dağılımını anlık takip edin.',
                'subtitle_en' => 'Monitor volatility, momentum and breadth across top crypto assets in real time.',
                'badge_tr' => 'Kripto İstatistik',
                'badge_en' => 'Crypto Insights',
                'gradient' => 'from-indigo-600 via-violet-700 to-fuchsia-800',
                'chip' => 'text-violet-700 bg-violet-50 border-violet-200',
                'chart_color' => '#7c3aed',
                'preferred_symbols' => ['BTC', 'ETH', 'USDT', 'XRP', 'BNB', 'SOL', 'DOGE', 'AVAX', 'TON'],
                'route_name' => 'markets.cryptos',
                'ad_slot_top' => 'markets_cryptos_top',
            ],
        );
    }

    /**
     * @param  array<int, string>  $types
     * @param  array<string, mixed>  $config
     */
    private function renderCategoryPage(
        MarketDataService $marketDataService,
        array $types,
        array $config,
    ): View {
        $defaultPayload = [
            'records' => collect(),
            'latestFetchedAt' => null,
            'stats' => [
                'total' => 0,
                'positive' => 0,
                'negative' => 0,
                'neutral' => 0,
                'positive_ratio' => 0.0,
                'avg_change' => 0.0,
                'last24_count' => 0,
            ],
            'topGainer' => null,
            'topLoser' => null,
            'highestPrice' => null,
            'lowestPrice' => null,
            'changeLeaders' => collect(),
            'chartSymbols' => collect(),
        ];

        if (! Schema::hasTable('market_records')) {
            return view('markets.category', array_merge($defaultPayload, [
                'config' => $config,
                'metaTitle' => localized_text($config['title_tr'] ?? '', $config['title_en'] ?? ''),
                'metaDescription' => localized_text($config['subtitle_tr'] ?? '', $config['subtitle_en'] ?? ''),
            ]));
        }

        if (MarketRecord::query()->doesntExist()) {
            try {
                $marketDataService->pullAndStore();
            } catch (\Throwable $exception) {
                report($exception);
            }
        }

        $records = MarketRecord::query()
            ->latestSnapshot()
            ->whereIn('type', $types)
            ->orderByDesc('change_rate')
            ->orderBy('code')
            ->get()
            ->values();

        $latestFetchedAt = $records->sortByDesc('fetched_at')->first()?->fetched_at_istanbul;

        $positiveCount = $records->filter(fn (MarketRecord $record): bool => (float) $record->change_rate > 0)->count();
        $negativeCount = $records->filter(fn (MarketRecord $record): bool => (float) $record->change_rate < 0)->count();
        $neutralCount = max(0, $records->count() - $positiveCount - $negativeCount);
        $positiveRatio = $records->count() > 0 ? ($positiveCount / $records->count()) * 100 : 0;
        $averageChange = (float) ($records->avg('change_rate') ?? 0);

        $topGainer = $records
            ->filter(fn (MarketRecord $record): bool => $record->change_rate !== null)
            ->sortByDesc('change_rate')
            ->first();

        $topLoser = $records
            ->filter(fn (MarketRecord $record): bool => $record->change_rate !== null)
            ->sortBy('change_rate')
            ->first();

        $highestPrice = $records
            ->filter(fn (MarketRecord $record): bool => $record->effective_price > 0)
            ->sortByDesc(fn (MarketRecord $record): float => (float) $record->effective_price)
            ->first();

        $lowestPrice = $records
            ->filter(fn (MarketRecord $record): bool => $record->effective_price > 0)
            ->sortBy(fn (MarketRecord $record): float => (float) $record->effective_price)
            ->first();

        $changeLeaders = $records
            ->filter(fn (MarketRecord $record): bool => $record->change_rate !== null)
            ->sortByDesc(fn (MarketRecord $record): float => abs((float) $record->change_rate))
            ->take(10)
            ->values();

        $chartSymbols = $this->resolveChartSymbols($records, collect($config['preferred_symbols'] ?? []));

        $recordsLast24 = MarketRecord::query()
            ->whereIn('type', $types)
            ->where('fetched_at', '>=', now('UTC')->subDay())
            ->count();

        return view('markets.category', [
            'config' => $config,
            'records' => $records,
            'latestFetchedAt' => $latestFetchedAt,
            'stats' => [
                'total' => $records->count(),
                'positive' => $positiveCount,
                'negative' => $negativeCount,
                'neutral' => $neutralCount,
                'positive_ratio' => $positiveRatio,
                'avg_change' => $averageChange,
                'last24_count' => $recordsLast24,
            ],
            'topGainer' => $topGainer,
            'topLoser' => $topLoser,
            'highestPrice' => $highestPrice,
            'lowestPrice' => $lowestPrice,
            'changeLeaders' => $changeLeaders,
            'chartSymbols' => $chartSymbols,
            'metaTitle' => localized_text($config['title_tr'] ?? '', $config['title_en'] ?? ''),
            'metaDescription' => localized_text($config['subtitle_tr'] ?? '', $config['subtitle_en'] ?? ''),
        ]);
    }

    /**
     * @param  Collection<int, MarketRecord>  $records
     * @param  Collection<int, string>  $preferredSymbols
     * @return Collection<int, string>
     */
    private function resolveChartSymbols(Collection $records, Collection $preferredSymbols): Collection
    {
        $preferred = $preferredSymbols
            ->map(fn (string $symbol): string => strtoupper(trim($symbol)))
            ->filter()
            ->values();

        $available = $records->pluck('code');

        $primary = $preferred
            ->filter(fn (string $symbol): bool => $available->contains($symbol))
            ->values();

        if ($primary->count() >= 8) {
            return $primary->take(8)->values();
        }

        $fallback = $available
            ->filter(fn (string $symbol): bool => ! $primary->contains($symbol))
            ->take(8 - $primary->count())
            ->values();

        return $primary->concat($fallback)->values();
    }
}
