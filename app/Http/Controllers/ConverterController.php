<?php

namespace App\Http\Controllers;

use App\Models\MarketRecord;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ConverterController extends Controller
{
    public function index(): View
    {
        [$currencyRates, $goldRates, $latestFetchedAt] = $this->buildMarketPayload();

        return view('converter', [
            'currencyRates' => $currencyRates,
            'goldRates' => $goldRates,
            'latestFetchedAt' => $latestFetchedAt,
        ]);
    }

    public function multi(): View
    {
        [$currencyRates, $goldRates, $latestFetchedAt] = $this->buildMarketPayload();

        return view('multi-converter', [
            'currencyRates' => $currencyRates,
            'goldRates' => $goldRates,
            'latestFetchedAt' => $latestFetchedAt,
            'metaTitle' => localized_text('Çoklu Çeviri', 'Multi Converter'),
            'metaDescription' => localized_text(
                'Tüm döviz kurlarını tek ekranda canlı olarak karşılaştırın ve herhangi bir para birimini değiştirerek hepsinin karşılığını anında görün.',
                'Compare all FX rates on one screen and update any currency amount to instantly sync all others.',
            ),
        ]);
    }

    /**
     * @return array{0:\Illuminate\Support\Collection<int, array{code:string,name:string,price:float}>,1:\Illuminate\Support\Collection<int, array{code:string,name:string,price:float}>,2:?\Illuminate\Support\Carbon}
     */
    private function buildMarketPayload(): array
    {
        $tryName = $this->defaultTryName();

        if (! Schema::hasTable('market_records')) {
            return [
                collect([
                    ['code' => 'TRY', 'name' => $tryName, 'price' => 1.0],
                ]),
                collect(),
                null,
            ];
        }

        $latestRecords = MarketRecord::query()
            ->latestSnapshot()
            ->orderBy('code')
            ->get();

        $currencyRates = collect([
            [
                'code' => 'TRY',
                'name' => $tryName,
                'price' => 1.0,
            ],
        ])->merge(
            $latestRecords
                ->where('type', 'Currency')
                ->map(fn (MarketRecord $record): array => [
                    'code' => $record->code,
                    'name' => $record->name ?: $record->code,
                    'price' => (float) $record->effective_price,
                ])
                ->values(),
        )->values();

        $goldRates = $latestRecords
            ->filter(fn (MarketRecord $record): bool => in_array($record->type, ['Gold', 'Platinum', 'Palladium'], true))
            ->map(fn (MarketRecord $record): array => [
                'code' => $record->code,
                'name' => $record->name ?: $record->code,
                'price' => (float) $record->effective_price,
            ])
            ->filter(fn (array $record): bool => $record['price'] > 0)
            ->values();

        return [
            $currencyRates,
            $goldRates,
            $latestRecords->sortByDesc('fetched_at')->first()?->fetched_at_istanbul,
        ];
    }

    private function defaultTryName(): string
    {
        return app()->getLocale() === 'en' ? 'Turkish Lira' : 'Türk Lirası';
    }
}
