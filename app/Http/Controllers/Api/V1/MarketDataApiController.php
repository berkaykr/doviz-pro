<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\MarketRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MarketDataApiController extends Controller
{
    public function quotes(Request $request): JsonResponse
    {
        if (! Schema::hasTable('market_records')) {
            return response()->json([
                'ok' => true,
                'updated_at' => null,
                'count' => 0,
                'data' => [],
            ]);
        }

        $symbols = collect(explode(',', (string) $request->query('symbols', '')))
            ->map(fn (string $symbol): string => strtoupper(trim($symbol)))
            ->filter()
            ->values();

        $type = trim((string) $request->query('type', ''));

        $query = MarketRecord::query()
            ->latestSnapshot($symbols->isNotEmpty() ? $symbols->all() : null)
            ->orderBy('code');

        if ($type !== '') {
            $query->where('type', $type);
        }

        $records = $query->get();

        $latestRecord = $records
            ->sortByDesc('fetched_at')
            ->first();

        return response()->json([
            'ok' => true,
            'updated_at' => $latestRecord?->fetched_at_istanbul?->format('Y-m-d H:i:s'),
            'updated_at_iso' => $latestRecord?->fetched_at_istanbul?->toIso8601String(),
            'count' => $records->count(),
            'data' => $records->values()->map(fn (MarketRecord $record): array => $this->transformRecord($record)),
        ]);
    }

    public function quote(string $code): JsonResponse
    {
        if (! Schema::hasTable('market_records')) {
            return response()->json([
                'ok' => false,
                'message' => 'Veri tablosu hazır değil.',
            ], 503);
        }

        $code = strtoupper($code);
        abort_unless(preg_match('/^[A-Z0-9]+$/', $code) === 1, 404);

        $record = MarketRecord::query()
            ->latestSnapshot([$code])
            ->first();

        if (! $record) {
            return response()->json([
                'ok' => false,
                'message' => 'Sembol bulunamadı.',
            ], 404);
        }

        return response()->json([
            'ok' => true,
            'updated_at' => $record->fetched_at_istanbul?->format('Y-m-d H:i:s'),
            'updated_at_iso' => $record->fetched_at_istanbul?->toIso8601String(),
            'data' => $this->transformRecord($record),
        ]);
    }

    public function chart(string $code, Request $request): JsonResponse
    {
        if (! Schema::hasTable('market_records')) {
            return response()->json([
                'ok' => true,
                'symbol' => strtoupper($code),
                'hours' => (int) $request->integer('hours', 72),
                'points' => [],
            ]);
        }

        $code = strtoupper($code);
        abort_unless(preg_match('/^[A-Z0-9]+$/', $code) === 1, 404);

        $hours = min(max((int) $request->integer('hours', 72), 6), 240);
        $startAt = now('UTC')->subHours($hours);

        $points = MarketRecord::query()
            ->where('code', $code)
            ->where('fetched_at', '>=', $startAt)
            ->orderBy('fetched_at')
            ->get()
            ->map(fn (MarketRecord $record): array => [
                'time' => $record->fetched_at_istanbul?->format('Y-m-d H:i:s'),
                'price' => $record->effective_price,
            ])
            ->filter(fn (array $point): bool => (float) $point['price'] > 0)
            ->values();

        return response()->json([
            'ok' => true,
            'symbol' => $code,
            'hours' => $hours,
            'points' => $points,
        ]);
    }

    public function stats(): JsonResponse
    {
        if (! Schema::hasTable('market_records')) {
            return response()->json([
                'ok' => true,
                'updated_at' => null,
                'counts' => [
                    'all' => 0,
                    'positive' => 0,
                    'negative' => 0,
                    'neutral' => 0,
                ],
                'top_gainer' => null,
                'top_loser' => null,
            ]);
        }

        $records = MarketRecord::query()
            ->latestSnapshot()
            ->get();

        $topGainer = $records
            ->whereNotNull('change_rate')
            ->sortByDesc('change_rate')
            ->first();

        $topLoser = $records
            ->whereNotNull('change_rate')
            ->sortBy('change_rate')
            ->first();

        $latestRecord = $records
            ->sortByDesc('fetched_at')
            ->first();

        return response()->json([
            'ok' => true,
            'updated_at' => $latestRecord?->fetched_at_istanbul?->format('Y-m-d H:i:s'),
            'updated_at_iso' => $latestRecord?->fetched_at_istanbul?->toIso8601String(),
            'counts' => [
                'all' => $records->count(),
                'positive' => $records->where('change_rate', '>', 0)->count(),
                'negative' => $records->where('change_rate', '<', 0)->count(),
                'neutral' => $records->where('change_rate', 0)->count(),
            ],
            'top_gainer' => $topGainer ? $this->transformRecord($topGainer) : null,
            'top_loser' => $topLoser ? $this->transformRecord($topLoser) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function transformRecord(MarketRecord $record): array
    {
        return [
            'code' => $record->code,
            'type' => $record->type,
            'name' => $record->name ?: $record->code,
            'buying' => $record->buying,
            'selling' => $record->selling,
            'change_rate' => $record->change_rate,
            'usd_price' => $record->usd_price,
            'try_price' => $record->try_price,
            'price' => $record->effective_price,
            'source_update_at' => $record->source_update_at_istanbul?->toIso8601String(),
            'fetched_at' => $record->fetched_at_istanbul?->format('Y-m-d H:i:s'),
            'fetched_at_iso' => $record->fetched_at_istanbul?->toIso8601String(),
        ];
    }
}
