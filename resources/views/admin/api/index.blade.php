@extends('layouts.admin')

@section('content')
    <section class="mb-8">
        <h1 class="section-title">{{ localized_text('API Yönetimi', 'API Management') }}</h1>
        <p class="mt-2 text-sm text-slate-600">
            {{ localized_text('API eriþimini, limitleri ve kullanýcý bazlý metrikleri bu ekrandan yönetin.', 'Manage API access, limits and per-user metrics from this screen.') }}
        </p>
    </section>

    <section class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Toplam Kullanýcý', 'Total Users') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $apiSummary['total_users'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ localized_text('API aktif: ', 'API enabled: ') }}{{ number_format((int) $apiSummary['api_enabled_users'], 0, ',', '.') }}</p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('API Anahtarlarý', 'API Keys') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $apiSummary['total_keys'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ localized_text('Aktif: ', 'Active: ') }}{{ number_format((int) $apiSummary['active_keys'], 0, ',', '.') }}</p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:col-span-2 xl:col-span-1">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('API Ýstekleri', 'API Requests') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $apiSummary['today_requests'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ localized_text('Toplam: ', 'Total: ') }}{{ number_format((int) $apiSummary['total_requests'], 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mb-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-slate-900">{{ localized_text('Global API Ayarlarý', 'Global API Settings') }}</h2>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                {{ localized_text('Dokümantasyon kapalýysa API kullanýmý da kapanýr.', 'If docs are disabled, API usage is also blocked.') }}
            </span>
        </div>

        <form method="POST" action="{{ route('admin.api.settings.update') }}" class="grid gap-4 md:grid-cols-2">
            @csrf
            @method('PUT')

            <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="api_enabled" value="1" @checked(old('api_enabled', $settings['api_enabled']) === '1') class="rounded border-slate-300">
                {{ localized_text('API aktif', 'API enabled') }}
            </label>

            <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
                <input type="checkbox" name="api_docs_enabled" value="1" @checked(old('api_docs_enabled', $settings['api_docs_enabled']) === '1') class="rounded border-slate-300">
                {{ localized_text('API dokümantasyonu aktif', 'API documentation enabled') }}
            </label>

            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Varsayýlan Günlük Limit', 'Default Daily Limit') }}</label>
                <input type="number" min="-1" max="1000000" name="api_default_daily_limit" value="{{ old('api_default_daily_limit', $settings['api_default_daily_limit']) }}" class="w-full rounded-xl border-slate-300 text-sm">
                <p class="mt-1 text-xs text-slate-500">{{ localized_text('-1 = limitsiz', '-1 = unlimited') }}</p>
            </div>

            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Dakikalýk Ýstek Limiti', 'Per-minute Request Limit') }}</label>
                <input type="number" min="1" max="10000" name="api_rate_limit_per_minute" value="{{ old('api_rate_limit_per_minute', $settings['api_rate_limit_per_minute']) }}" class="w-full rounded-xl border-slate-300 text-sm">
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">
                    {{ localized_text('API Ayarlarýný Kaydet', 'Save API Settings') }}
                </button>
            </div>
        </form>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900">{{ localized_text('Kullanýcý API Limitleri', 'User API Limits') }}</h2>
        <p class="mt-2 text-sm text-slate-600">
            {{ localized_text('Kullanýcýlarýn API eriþimini ve limitlerini yönetin, key ve istek istatistiklerini takip edin.', 'Manage user API access and limits, and track key/request statistics.') }}
        </p>

        <div class="mt-4 space-y-3 responsive-mobile-only">
            @foreach ($users as $user)
                @php
                    $todayCount = (int) ($todayUsage[$user->id] ?? 0);
                    $lastUsedAt = $user->api_keys_max_last_used_at ? \Carbon\Carbon::parse($user->api_keys_max_last_used_at, 'UTC')->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i') : '-';
                @endphp
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-bold text-slate-900">{{ $user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                        @if ($user->is_admin)
                            <span class="rounded-full bg-indigo-100 px-2 py-0.5 text-[11px] font-semibold text-indigo-700">{{ localized_text('Admin', 'Admin') }}</span>
                        @endif
                    </div>

                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-slate-700">
                        <p>{{ localized_text('Bugün', 'Today') }}: <strong>{{ number_format($todayCount, 0, ',', '.') }}</strong></p>
                        <p>{{ localized_text('Toplam Ýstek', 'Total Requests') }}: <strong>{{ number_format((int) ($user->api_requests_total_count ?? 0), 0, ',', '.') }}</strong></p>
                        <p>{{ localized_text('Toplam Key', 'Total Keys') }}: <strong>{{ number_format((int) ($user->api_keys_total_count ?? 0), 0, ',', '.') }}</strong></p>
                        <p>{{ localized_text('Aktif Key', 'Active Keys') }}: <strong>{{ number_format((int) ($user->api_keys_active_count ?? 0), 0, ',', '.') }}</strong></p>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">{{ localized_text('Son Kullaným', 'Last Usage') }}: {{ $lastUsedAt }}</p>

                    <form method="POST" action="{{ route('admin.api.users.update', $user) }}" class="mt-3 grid gap-2">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="page" value="{{ $users->currentPage() }}">

                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                            <input type="checkbox" name="api_enabled" value="1" @checked($user->api_enabled) class="rounded border-slate-300">
                            {{ localized_text('API Açýk', 'API On') }}
                        </label>

                        <input type="number" min="-1" max="1000000" name="api_daily_limit" value="{{ $user->api_daily_limit }}" class="w-full rounded-lg border-slate-300 text-xs">

                        <button type="submit" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white">
                            {{ localized_text('Kaydet', 'Save') }}
                        </button>
                        <p class="text-[11px] text-slate-500">{{ localized_text('-1 = limitsiz limit', '-1 = unlimited limit') }}</p>
                    </form>
                </article>
            @endforeach
        </div>

        <div class="mt-4 responsive-desktop-only overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-3 py-3">{{ localized_text('Kullanýcý', 'User') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Bugün', 'Today') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Toplam Ýstek', 'Total Requests') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Toplam Key', 'Total Keys') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Aktif Key', 'Active Keys') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Son Kullaným', 'Last Usage') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Ayarlar', 'Settings') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        @php
                            $todayCount = (int) ($todayUsage[$user->id] ?? 0);
                            $lastUsedAt = $user->api_keys_max_last_used_at ? \Carbon\Carbon::parse($user->api_keys_max_last_used_at, 'UTC')->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i') : '-';
                        @endphp
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-3 align-top">
                                <p class="font-bold text-slate-900">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                                @if ($user->is_admin)
                                    <span class="mt-1 inline-flex rounded-full bg-indigo-100 px-2 py-0.5 text-[11px] font-semibold text-indigo-700">{{ localized_text('Admin', 'Admin') }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 align-top">{{ number_format($todayCount, 0, ',', '.') }}</td>
                            <td class="px-3 py-3 align-top">{{ number_format((int) ($user->api_requests_total_count ?? 0), 0, ',', '.') }}</td>
                            <td class="px-3 py-3 align-top">{{ number_format((int) ($user->api_keys_total_count ?? 0), 0, ',', '.') }}</td>
                            <td class="px-3 py-3 align-top">{{ number_format((int) ($user->api_keys_active_count ?? 0), 0, ',', '.') }}</td>
                            <td class="px-3 py-3 align-top">{{ $lastUsedAt }}</td>
                            <td class="px-3 py-3 align-top">
                                <form method="POST" action="{{ route('admin.api.users.update', $user) }}" class="grid gap-2 sm:grid-cols-[auto_150px_auto] sm:items-center">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="page" value="{{ $users->currentPage() }}">

                                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700">
                                        <input type="checkbox" name="api_enabled" value="1" @checked($user->api_enabled) class="rounded border-slate-300">
                                        {{ localized_text('API Açýk', 'API On') }}
                                    </label>

                                    <input type="number" min="-1" max="1000000" name="api_daily_limit" value="{{ $user->api_daily_limit }}" class="w-full rounded-lg border-slate-300 text-xs">

                                    <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white">
                                        {{ localized_text('Kaydet', 'Save') }}
                                    </button>
                                </form>
                                <p class="mt-1 text-[11px] text-slate-500">{{ localized_text('-1 = limitsiz limit', '-1 = unlimited limit') }}</p>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </section>
@endsection



