<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketRecord;
use App\Services\MarketDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function index(Request $request): View
    {
        $type = trim((string) $request->string('type'));
        $search = strtoupper(trim((string) $request->string('search')));

        $query = MarketRecord::query()
            ->latestSnapshot()
            ->orderBy('type')
            ->orderBy('code');

        if ($type !== '') {
            $query->where('type', $type);
        }

        if ($search !== '') {
            $query->where('code', 'like', "%{$search}%");
        }

        $latestRecords = $query->paginate(50)->withQueryString();

        $types = MarketRecord::query()
            ->latestSnapshot()
            ->select('type')
            ->whereNotNull('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        $symbols = MarketRecord::query()
            ->latestSnapshot()
            ->select('code')
            ->orderBy('code')
            ->pluck('code');

        $selectedSymbol = strtoupper((string) $request->string('symbol', $symbols->first() ?? 'USD'));

        if (! $symbols->contains($selectedSymbol) && $symbols->isNotEmpty()) {
            $selectedSymbol = $symbols->first();
        }

        $historySeries = MarketRecord::query()
            ->where('code', $selectedSymbol)
            ->orderByDesc('fetched_at')
            ->limit(72)
            ->get()
            ->reverse()
            ->map(fn (MarketRecord $record): array => [
                'time' => $record->fetched_at_istanbul?->format('d.m H:i'),
                'price' => $record->effective_price,
            ])
            ->filter(fn (array $point): bool => $point['price'] > 0)
            ->values();

        return view('admin.quotes.index', [
            'latestRecords' => $latestRecords,
            'types' => $types,
            'symbols' => $symbols,
            'selectedSymbol' => $selectedSymbol,
            'historySeries' => $historySeries,
        ]);
    }

    public function fetchNow(MarketDataService $marketDataService): RedirectResponse
    {
        try {
            $result = $marketDataService->pullAndStore();

            return redirect()
                ->route('admin.quotes.index')
                ->with('status', "{$result['count']} kayıt eklendi.");
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.quotes.index')
                ->withErrors(['fetch' => $exception->getMessage()]);
        }
    }
}
