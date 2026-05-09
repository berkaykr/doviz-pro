<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use App\Models\ApiRequestUsage;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ApiManagementController extends Controller
{
    public function index(): View
    {
        if (! Schema::hasTable('api_keys') || ! Schema::hasTable('api_request_usages')) {
            return view('admin.api.index', [
                'users' => User::query()->paginate(1),
                'todayUsage' => collect(),
                'apiSummary' => [
                    'total_users' => 0,
                    'api_enabled_users' => 0,
                    'total_keys' => 0,
                    'active_keys' => 0,
                    'today_requests' => 0,
                    'total_requests' => 0,
                ],
                'settings' => [
                    'api_enabled' => setting('api_enabled', '1'),
                    'api_docs_enabled' => setting('api_docs_enabled', '1'),
                    'api_default_daily_limit' => (int) setting('api_default_daily_limit', 1000),
                    'api_rate_limit_per_minute' => (int) setting('api_rate_limit_per_minute', 60),
                ],
            ]);
        }

        $today = now()->toDateString();

        $users = User::query()
            ->withCount([
                'apiKeys as api_keys_total_count',
                'apiKeys as api_keys_active_count' => fn ($query) => $query->where('is_active', true),
            ])
            ->withSum('apiRequestUsages as api_requests_total_count', 'request_count')
            ->withMax('apiKeys', 'last_used_at')
            ->orderByDesc('is_admin')
            ->orderBy('name')
            ->paginate(25);

        $todayUsage = ApiRequestUsage::query()
            ->selectRaw('user_id, SUM(request_count) as total')
            ->where('usage_date', $today)
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $apiSummary = [
            'total_users' => User::query()->count(),
            'api_enabled_users' => User::query()->where('api_enabled', true)->count(),
            'total_keys' => ApiKey::query()->count(),
            'active_keys' => ApiKey::query()->where('is_active', true)->count(),
            'today_requests' => (int) ApiRequestUsage::query()
                ->where('usage_date', $today)
                ->sum('request_count'),
            'total_requests' => (int) ApiRequestUsage::query()->sum('request_count'),
        ];

        return view('admin.api.index', [
            'users' => $users,
            'todayUsage' => $todayUsage,
            'apiSummary' => $apiSummary,
            'settings' => [
                'api_enabled' => setting('api_enabled', '1'),
                'api_docs_enabled' => setting('api_docs_enabled', '1'),
                'api_default_daily_limit' => (int) setting('api_default_daily_limit', 1000),
                'api_rate_limit_per_minute' => (int) setting('api_rate_limit_per_minute', 60),
            ],
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('site_settings')) {
            return back()->withErrors(['api' => 'Ayar tablosu hazır değil.']);
        }

        $validated = $request->validate([
            'api_default_daily_limit' => ['required', 'integer', 'min:-1', 'max:1000000'],
            'api_rate_limit_per_minute' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        SiteSetting::setValue('api_enabled', $request->boolean('api_enabled') ? '1' : '0', 'api');
        SiteSetting::setValue('api_docs_enabled', $request->boolean('api_docs_enabled') ? '1' : '0', 'api');
        SiteSetting::setValue('api_default_daily_limit', (string) $validated['api_default_daily_limit'], 'api');
        SiteSetting::setValue('api_rate_limit_per_minute', (string) $validated['api_rate_limit_per_minute'], 'api');
        SiteSetting::clearCache();

        return redirect()
            ->route('admin.api.index')
            ->with('status', 'API ayarları güncellendi.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        if (! Schema::hasColumn('users', 'api_daily_limit') || ! Schema::hasColumn('users', 'api_enabled')) {
            return back()->withErrors(['api' => 'Kullanıcı API alanları hazır değil.']);
        }

        $validated = $request->validate([
            'api_daily_limit' => ['required', 'integer', 'min:-1', 'max:1000000'],
        ]);

        $user->update([
            'api_enabled' => $request->boolean('api_enabled'),
            'api_daily_limit' => $validated['api_daily_limit'],
        ]);

        return redirect()
            ->route('admin.api.index', ['page' => $request->integer('page', 1)])
            ->with('status', "{$user->email} için API ayarları güncellendi.");
    }
}

