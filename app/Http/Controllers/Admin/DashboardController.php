<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdSlot;
use App\Models\MarketRecord;
use App\Models\StaticPage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $latestSnapshotCount = MarketRecord::query()
            ->latestSnapshot()
            ->count();

        $latestRecord = MarketRecord::query()
            ->latest('fetched_at')
            ->first();

        return view('admin.dashboard', [
            'latestSnapshotCount' => $latestSnapshotCount,
            'allRecordsCount' => MarketRecord::query()->count(),
            'pagesCount' => StaticPage::query()->count(),
            'activeAdsCount' => AdSlot::query()->where('is_active', true)->count(),
            'lastFetchedAt' => $latestRecord?->fetched_at_istanbul,
            'recordsLast24h' => MarketRecord::query()
                ->where('fetched_at', '>=', now('UTC')->subDay())
                ->count(),
        ]);
    }
}
