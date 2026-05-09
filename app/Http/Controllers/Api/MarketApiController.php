<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MarketRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MarketApiController extends Controller
{
    public function liveStats(): JsonResponse
    {
        if (! Schema::hasTable('market_records')) {
            return response()->json([
                'updated_at' => null,
                'counts' => [
                    'all' => 0,
                    'positive' => 0,
                    'negative' => 0,
                    'neutral' => 0,
                ],
                'highlights' => [],
                'top_gainer' => null,
                'top_loser' => null,
            ]);
        }

        $symbols = collect(explode(',', (string) request()->query('symbols', '')))
            ->map(fn (string $symbol): string => strtoupper(trim($symbol)))
            ->filter()
            ->values();

        $latestRecords = MarketRecord::query()
            ->latestSnapshot($symbols->isNotEmpty() ? $symbols->all() : null)
            ->get();

        $highlights = $latestRecords
            ->mapWithKeys(fn (MarketRecord $record): array => [
                $record->code => [
                    'name' => $record->name ?: $record->code,
                    'type' => $record->type,
                    'price' => $record->effective_price,
                    'change_rate' => $record->change_rate,
                ],
            ]);

        $topGainer = $latestRecords
            ->filter(fn (MarketRecord $record): bool => $record->change_rate !== null)
            ->sortByDesc('change_rate')
            ->first();

        $topLoser = $latestRecords
            ->filter(fn (MarketRecord $record): bool => $record->change_rate !== null)
            ->sortBy('change_rate')
            ->first();

        $latestRecord = $latestRecords
            ->sortByDesc('fetched_at')
            ->first();

        return response()->json([
            'updated_at' => $latestRecord?->fetched_at_istanbul?->format('Y-m-d H:i:s'),
            'updated_at_iso' => $latestRecord?->fetched_at_istanbul?->toIso8601String(),
            'counts' => [
                'all' => $latestRecords->count(),
                'positive' => $latestRecords->where('change_rate', '>', 0)->count(),
                'negative' => $latestRecords->where('change_rate', '<', 0)->count(),
                'neutral' => $latestRecords->where('change_rate', 0)->count(),
            ],
            'highlights' => $highlights,
            'top_gainer' => $topGainer ? [
                'code' => $topGainer->code,
                'name' => $topGainer->name ?: $topGainer->code,
                'change_rate' => $topGainer->change_rate,
            ] : null,
            'top_loser' => $topLoser ? [
                'code' => $topLoser->code,
                'name' => $topLoser->name ?: $topLoser->code,
                'change_rate' => $topLoser->change_rate,
            ] : null,
        ]);
    }

    public function chart(string $symbol, Request $request): JsonResponse
    {
        if (! Schema::hasTable('market_records')) {
            return response()->json([
                'symbol' => strtoupper($symbol),
                'hours' => (int) $request->integer('hours', 72),
                'points' => [],
            ]);
        }

        $symbol = strtoupper($symbol);

        abort_if(! preg_match('/^[A-Z0-9]+$/', $symbol), 404);

        $hours = min(max((int) $request->integer('hours', 72), 6), 240);
        $startAt = now('UTC')->subHours($hours);

        $points = MarketRecord::query()
            ->where('code', $symbol)
            ->where('fetched_at', '>=', $startAt)
            ->orderBy('fetched_at')
            ->get()
            ->map(fn (MarketRecord $record): array => [
                'time' => $record->fetched_at_istanbul?->format('d.m H:i'),
                'price' => $record->effective_price,
            ])
            ->filter(fn (array $point): bool => $point['price'] > 0)
            ->values();

        return response()->json([
            'symbol' => $symbol,
            'hours' => $hours,
            'points' => $points,
        ]);
    }
}
