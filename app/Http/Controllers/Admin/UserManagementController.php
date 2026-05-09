<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use App\Models\ApiRequestUsage;
use App\Models\IpBan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $hasApiTables = Schema::hasTable('api_keys') && Schema::hasTable('api_request_usages');
        $hasDemoModColumn = Schema::hasColumn('users', 'demo_mod');

        $usersQuery = User::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderByDesc('is_admin')
            ->orderBy('name');

        if ($hasApiTables) {
            $usersQuery
                ->withCount([
                    'apiKeys as api_keys_total_count',
                    'apiKeys as api_keys_active_count' => fn ($query) => $query->where('is_active', true),
                ])
                ->withSum('apiRequestUsages as api_requests_total_count', 'request_count')
                ->withMax('apiKeys', 'last_used_at');
        }

        $users = $usersQuery->paginate(20)->withQueryString();

        $todayUsage = $hasApiTables
            ? ApiRequestUsage::query()
                ->selectRaw('user_id, SUM(request_count) as total')
                ->where('usage_date', now()->toDateString())
                ->groupBy('user_id')
                ->pluck('total', 'user_id')
            : collect();

        if (Schema::hasTable('ip_bans')) {
            $ipBans = IpBan::query()
                ->orderByDesc('is_active')
                ->orderBy('ip_address')
                ->paginate(15, ['*'], 'ip_page')
                ->withQueryString();
        } else {
            $currentPage = max(1, (int) $request->integer('ip_page', 1));
            $ipBans = new LengthAwarePaginator([], 0, 15, $currentPage, [
                'path' => $request->url(),
                'pageName' => 'ip_page',
            ]);
        }

        $summary = [
            'total_users' => User::query()->count(),
            'banned_users' => Schema::hasColumn('users', 'is_banned')
                ? User::query()->where('is_banned', true)->count()
                : 0,
            'admin_users' => User::query()->where('is_admin', true)->count(),
            'total_keys' => Schema::hasTable('api_keys') ? ApiKey::query()->count() : 0,
            'total_requests' => Schema::hasTable('api_request_usages')
                ? (int) ApiRequestUsage::query()->sum('request_count')
                : 0,
            'active_ip_bans' => Schema::hasTable('ip_bans')
                ? IpBan::query()->active()->count()
                : 0,
        ];

        return view('admin.users.index', [
            'users' => $users,
            'todayUsage' => $todayUsage,
            'ipBans' => $ipBans,
            'summary' => $summary,
            'search' => $search,
            'hasDemoModColumn' => $hasDemoModColumn,
        ]);
    }

    public function edit(Request $request, User $user): View
    {
        $search = trim((string) $request->string('search'));
        $page = max(1, (int) $request->integer('page', 1));

        $hasApiTables = Schema::hasTable('api_keys') && Schema::hasTable('api_request_usages');
        $hasApiEnabledColumn = Schema::hasColumn('users', 'api_enabled');
        $hasApiDailyLimitColumn = Schema::hasColumn('users', 'api_daily_limit');
        $hasBanColumns = Schema::hasColumn('users', 'is_banned') && Schema::hasColumn('users', 'ban_reason');

        $stats = [
            'today_requests' => 0,
            'total_requests' => 0,
            'total_keys' => 0,
            'active_keys' => 0,
            'last_used_at' => null,
        ];

        if ($hasApiTables) {
            $stats['today_requests'] = (int) ApiRequestUsage::query()
                ->where('user_id', $user->id)
                ->where('usage_date', now()->toDateString())
                ->sum('request_count');

            $stats['total_requests'] = (int) ApiRequestUsage::query()
                ->where('user_id', $user->id)
                ->sum('request_count');

            $stats['total_keys'] = (int) ApiKey::query()
                ->where('user_id', $user->id)
                ->count();

            $stats['active_keys'] = (int) ApiKey::query()
                ->where('user_id', $user->id)
                ->where('is_active', true)
                ->count();

            $stats['last_used_at'] = ApiKey::query()
                ->where('user_id', $user->id)
                ->max('last_used_at');
        }

        return view('admin.users.edit', [
            'user' => $user,
            'stats' => $stats,
            'search' => $search,
            'page' => $page,
            'hasApiEnabledColumn' => $hasApiEnabledColumn,
            'hasApiDailyLimitColumn' => $hasApiDailyLimitColumn,
            'hasBanColumns' => $hasBanColumns,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'api_daily_limit' => ['nullable', 'integer', 'min:-1', 'max:1000000'],
            'ban_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $currentUser = $request->user();
        $setAdmin = $request->boolean('is_admin');
        $setBanned = $request->boolean('is_banned');

        if ($currentUser && $currentUser->id === $user->id && ! $setAdmin) {
            return back()->withErrors([
                'users' => localized_text('Kendi admin yetkinizi kaldıramazsınız.', 'You cannot remove your own admin role.'),
            ]);
        }

        if ($currentUser && $currentUser->id === $user->id && $setBanned) {
            return back()->withErrors([
                'users' => localized_text('Kendinizi banlayamazsınız.', 'You cannot ban yourself.'),
            ]);
        }

        $payload = [
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'is_admin' => $setAdmin,
        ];

        if (Schema::hasColumn('users', 'api_enabled')) {
            $payload['api_enabled'] = $request->boolean('api_enabled');
        }

        if (Schema::hasColumn('users', 'api_daily_limit')) {
            $payload['api_daily_limit'] = $validated['api_daily_limit'] ?? $user->api_daily_limit ?? 1000;
        }

        if (Schema::hasColumn('users', 'is_banned')) {
            $payload['is_banned'] = $setBanned;
        }

        if (Schema::hasColumn('users', 'ban_reason')) {
            $payload['ban_reason'] = $setBanned ? ($validated['ban_reason'] ?? null) : null;
        }

        if (Schema::hasColumn('users', 'banned_at')) {
            $wasBanned = (bool) $user->is_banned;
            $payload['banned_at'] = $setBanned
                ? ($wasBanned ? $user->banned_at : now())
                : null;
        }

        $user->update($payload);

        return redirect()
            ->route('admin.users.edit', [
                'user' => $user,
                'search' => $request->string('search'),
                'page' => $request->integer('page', 1),
            ])
            ->with('status', localized_text('Kullanıcı kaydı güncellendi.', 'User record updated.'));
    }

    public function storeIpBan(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('ip_bans')) {
            return back()->withErrors([
                'ip_bans' => localized_text('IP ban tablosu hazır değil.', 'IP ban table is not ready.'),
            ]);
        }

        $validated = $request->validate([
            'ip_address' => ['required', 'ip'],
            'reason' => ['nullable', 'string', 'max:500'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        IpBan::query()->updateOrCreate(
            ['ip_address' => $validated['ip_address']],
            [
                'reason' => $validated['reason'] ?? null,
                'is_active' => true,
                'expires_at' => $validated['expires_at'] ?? null,
                'created_by' => $request->user()?->id,
            ],
        );

        return redirect()
            ->route('admin.users.index', ['ip_page' => $request->integer('ip_page', 1)])
            ->with('status', localized_text('IP ban kayd? eklendi.', 'IP ban record created.'));
    }

    public function updateIpBan(Request $request, IpBan $ipBan): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $ipBan->update([
            'is_active' => $request->boolean('is_active'),
            'reason' => $validated['reason'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
        ]);

        return redirect()
            ->route('admin.users.index', ['ip_page' => $request->integer('ip_page', 1)])
            ->with('status', localized_text('IP ban kaydı güncellendi.', 'IP ban record updated.'));
    }

    public function destroyIpBan(Request $request, IpBan $ipBan): RedirectResponse
    {
        $ipBan->delete();

        return redirect()
            ->route('admin.users.index', ['ip_page' => $request->integer('ip_page', 1)])
            ->with('status', localized_text('IP ban kayd? silindi.', 'IP ban record removed.'));
    }
}
