@extends('layouts.admin')

@section('content')
    <section class="mb-8">
        <h1 class="section-title">{{ localized_text('Kullanýcýlar', 'Users') }}</h1>
        <p class="mt-2 text-sm text-slate-600">
            {{ localized_text('Kullanýcýlarý tablo görünümünde listeleyin, sayfalayýn ve düzenleme ekranýndan yönetin.', 'List users in a table, paginate, and manage them from the edit screen.') }}
        </p>
    </section>

    <section class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Toplam Kullanýcý', 'Total Users') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $summary['total_users'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Banlý Kullanýcý', 'Banned Users') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $summary['banned_users'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Admin Kullanýcý', 'Admin Users') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $summary['admin_users'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Toplam API Key', 'Total API Keys') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $summary['total_keys'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Toplam API Ýsteði', 'Total API Requests') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $summary['total_requests'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Aktif IP Ban', 'Active IP Bans') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $summary['active_ip_bans'], 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mb-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid gap-3 md:grid-cols-[minmax(0,1fr)_auto]">
            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Kullanýcý Ara', 'Search User') }}</label>
                <input
                    name="search"
                    value="{{ $search }}"
                    class="w-full rounded-xl border-slate-300 text-sm"
                    placeholder="{{ localized_text('Ad veya e-posta', 'Name or email') }}"
                >
            </div>
            <div class="flex items-end">
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                    {{ localized_text('Filtrele', 'Filter') }}
                </button>
            </div>
        </form>
    </section>

    <section class="mb-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900">{{ localized_text('Kullanýcý Listesi', 'User Table') }}</h2>
        <p class="mt-2 text-sm text-slate-600">
            {{ localized_text('Kullanýcýyý düzenlemek için ilgili satýrdaki Düzenle butonunu kullanýn.', 'Use Edit in the related row to update a user.') }}
        </p>

        <div class="mt-5 space-y-3 responsive-mobile-only">
            @forelse ($users as $user)
                @php
                    $todayCount = (int) ($todayUsage[$user->id] ?? 0);
                    $totalRequests = (int) ($user->api_requests_total_count ?? 0);
                    $totalKeys = (int) ($user->api_keys_total_count ?? 0);
                    $activeKeys = (int) ($user->api_keys_active_count ?? 0);
                    $lastUsedAt = $user->api_keys_max_last_used_at
                        ? \Carbon\Carbon::parse($user->api_keys_max_last_used_at, 'UTC')->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i')
                        : '-';
                    $isDemoModUser = $hasDemoModColumn && ((($user->demo_mod ?? null) === true) || ((int) ($user->demo_mod ?? 0) === 1));
                @endphp
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-bold text-slate-900">{{ $user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            <p class="text-xs text-slate-500">#{{ $user->id }}</p>
                        </div>
                        <a
                            href="{{ route('admin.users.edit', ['user' => $user, 'search' => $search, 'page' => $users->currentPage()]) }}"
                            class="inline-flex rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700"
                        >
                            {{ localized_text('Düzenle', 'Edit') }}
                        </a>
                    </div>

                    <div class="mt-2 flex flex-wrap gap-1.5 text-[11px] font-semibold">
                        @if ($user->is_admin)
                            <span class="rounded-full bg-indigo-100 px-2 py-1 text-indigo-700">Admin</span>
                        @endif
                        @if ($isDemoModUser)
                            <span class="rounded-full bg-amber-100 px-2 py-1 text-amber-700">{{ localized_text('Demo Mod Yetkisi', 'Demo Mode Permission') }}</span>
                        @endif
                        @if (($user->is_banned ?? false) === true)
                            <span class="rounded-full bg-rose-100 px-2 py-1 text-rose-700">{{ localized_text('Banlý', 'Banned') }}</span>
                        @endif
                        @if (($user->api_enabled ?? false) === true)
                            <span class="rounded-full bg-emerald-100 px-2 py-1 text-emerald-700">{{ localized_text('API Açýk', 'API Enabled') }}</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2 py-1 text-slate-700">{{ localized_text('API Kapalý', 'API Disabled') }}</span>
                        @endif
                    </div>

                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-slate-700">
                        <p>{{ localized_text('Bugün', 'Today') }}: <strong>{{ number_format($todayCount, 0, ',', '.') }}</strong></p>
                        <p>{{ localized_text('Toplam', 'Total') }}: <strong>{{ number_format($totalRequests, 0, ',', '.') }}</strong></p>
                        <p>{{ localized_text('Aktif/Toplam Key', 'Active/Total Keys') }}: <strong>{{ number_format($activeKeys, 0, ',', '.') }} / {{ number_format($totalKeys, 0, ',', '.') }}</strong></p>
                        <p>{{ localized_text('Son Kullaným', 'Last Usage') }}: <strong>{{ $lastUsedAt }}</strong></p>
                    </div>
                </article>
            @empty
                <p class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-6 text-center text-sm text-slate-500">
                    {{ localized_text('Kullanýcý kaydý bulunamadý.', 'No user records found.') }}
                </p>
            @endforelse
        </div>

        <div class="mt-5 responsive-desktop-only overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-3 py-3">#</th>
                        <th class="px-3 py-3">{{ localized_text('Kullanýcý', 'User') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Durum', 'Status') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Ýstekler', 'Requests') }}</th>
                        <th class="px-3 py-3">{{ localized_text('API Anahtarlarý', 'API Keys') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Ýþlem', 'Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        @php
                            $todayCount = (int) ($todayUsage[$user->id] ?? 0);
                            $totalRequests = (int) ($user->api_requests_total_count ?? 0);
                            $totalKeys = (int) ($user->api_keys_total_count ?? 0);
                            $activeKeys = (int) ($user->api_keys_active_count ?? 0);
                            $lastUsedAt = $user->api_keys_max_last_used_at
                                ? \Carbon\Carbon::parse($user->api_keys_max_last_used_at, 'UTC')->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i')
                                : '-';
                            $isDemoModUser = $hasDemoModColumn && ((($user->demo_mod ?? null) === true) || ((int) ($user->demo_mod ?? 0) === 1));
                        @endphp
                        <tr class="border-b border-slate-100 align-top">
                            <td class="px-3 py-3 font-semibold text-slate-700">{{ $user->id }}</td>
                            <td class="px-3 py-3">
                                <p class="font-bold text-slate-900">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex flex-wrap gap-1.5 text-[11px] font-semibold">
                                    @if ($user->is_admin)
                                        <span class="rounded-full bg-indigo-100 px-2 py-1 text-indigo-700">Admin</span>
                                    @endif
                                    @if ($isDemoModUser)
                                        <span class="rounded-full bg-amber-100 px-2 py-1 text-amber-700">{{ localized_text('Demo Mod Yetkisi', 'Demo Mode Permission') }}</span>
                                    @endif
                                    @if (($user->is_banned ?? false) === true)
                                        <span class="rounded-full bg-rose-100 px-2 py-1 text-rose-700">{{ localized_text('Banlý', 'Banned') }}</span>
                                    @endif
                                    @if (($user->api_enabled ?? false) === true)
                                        <span class="rounded-full bg-emerald-100 px-2 py-1 text-emerald-700">{{ localized_text('API Açýk', 'API Enabled') }}</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2 py-1 text-slate-700">{{ localized_text('API Kapalý', 'API Disabled') }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-3 py-3 text-slate-700">
                                <p>{{ localized_text('Bugün', 'Today') }}: <span class="font-semibold">{{ number_format($todayCount, 0, ',', '.') }}</span></p>
                                <p>{{ localized_text('Toplam', 'Total') }}: <span class="font-semibold">{{ number_format($totalRequests, 0, ',', '.') }}</span></p>
                            </td>
                            <td class="px-3 py-3 text-slate-700">
                                <p>{{ localized_text('Aktif', 'Active') }} / {{ localized_text('Toplam', 'Total') }}: <span class="font-semibold">{{ number_format($activeKeys, 0, ',', '.') }} / {{ number_format($totalKeys, 0, ',', '.') }}</span></p>
                                <p class="text-xs text-slate-500">{{ localized_text('Son Kullaným', 'Last Usage') }}: {{ $lastUsedAt }}</p>
                            </td>
                            <td class="px-3 py-3">
                                <a
                                    href="{{ route('admin.users.edit', ['user' => $user, 'search' => $search, 'page' => $users->currentPage()]) }}"
                                    class="inline-flex rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                >
                                    {{ localized_text('Düzenle', 'Edit') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-sm text-slate-500">
                                {{ localized_text('Kullanýcý kaydý bulunamadý.', 'No user records found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-900">{{ localized_text('IP Ban Yönetimi', 'IP Ban Management') }}</h2>
        <p class="mt-2 text-sm text-slate-600">
            {{ localized_text('Belirli bir IP adresini banlayabilir, süreli veya süresiz engel uygulayabilirsiniz.', 'Ban specific IP addresses with temporary or permanent restrictions.') }}
        </p>

        <form method="POST" action="{{ route('admin.users.ip-bans.store') }}" class="mt-4 grid gap-3 lg:grid-cols-[minmax(180px,1fr)_minmax(0,1.6fr)_minmax(180px,1fr)_auto]">
            @csrf
            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">IP</label>
                <input name="ip_address" class="w-full rounded-xl border-slate-300 text-sm" placeholder="127.0.0.1">
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Neden', 'Reason') }}</label>
                <input name="reason" class="w-full rounded-xl border-slate-300 text-sm" placeholder="{{ localized_text('Opsiyonel', 'Optional') }}">
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Bitiþ', 'Expires') }}</label>
                <input type="datetime-local" name="expires_at" class="w-full rounded-xl border-slate-300 text-sm">
            </div>
            <div class="flex items-end">
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                    {{ localized_text('IP Ban Ekle', 'Add IP Ban') }}
                </button>
            </div>
        </form>

        <div class="mt-5 space-y-3 responsive-mobile-only">
            @forelse ($ipBans as $ipBan)
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-semibold text-slate-900">{{ $ipBan->ip_address }}</p>
                        @if ($ipBan->is_active)
                            <span class="rounded-full bg-rose-100 px-2 py-1 text-xs font-semibold text-rose-700">{{ localized_text('Aktif Ban', 'Active Ban') }}</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ localized_text('Pasif', 'Inactive') }}</span>
                        @endif
                    </div>
                    <p class="mt-1 text-xs text-slate-700">{{ localized_text('Neden', 'Reason') }}: {{ $ipBan->reason ?: '-' }}</p>
                    <p class="mt-1 text-xs text-slate-700">{{ localized_text('Bitiþ', 'Expires') }}: {{ $ipBan->expires_at ? \Carbon\Carbon::parse($ipBan->getRawOriginal('expires_at'), 'UTC')->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i') : '-' }}</p>
                    <p class="mt-1 text-xs text-slate-700">{{ localized_text('Hit', 'Hits') }}: {{ number_format((int) $ipBan->hit_count, 0, ',', '.') }}</p>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('admin.users.ip-bans.update', $ipBan) }}" class="inline-flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="ip_page" value="{{ $ipBans->currentPage() }}">
                            <input type="hidden" name="reason" value="{{ $ipBan->reason }}">
                            <input type="hidden" name="expires_at" value="{{ $ipBan->expires_at?->format('Y-m-d H:i:s') }}">
                            <input type="hidden" name="is_active" value="{{ $ipBan->is_active ? 0 : 1 }}">
                            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700">
                                {{ $ipBan->is_active ? localized_text('Pasif Yap', 'Deactivate') : localized_text('Aktif Yap', 'Activate') }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.users.ip-bans.destroy', $ipBan) }}" onsubmit="return confirm('{{ localized_text('IP ban kaydý silinsin mi?', 'Delete this IP ban record?') }}');">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="ip_page" value="{{ $ipBans->currentPage() }}">
                            <button type="submit" class="rounded-lg border border-rose-300 bg-white px-3 py-1.5 text-xs font-semibold text-rose-700">
                                {{ localized_text('Sil', 'Delete') }}
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-6 text-center text-sm text-slate-500">
                    {{ localized_text('IP ban kaydý bulunmuyor.', 'No IP ban records found.') }}
                </p>
            @endforelse
        </div>

        <div class="mt-5 responsive-desktop-only overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-3 py-3">IP</th>
                        <th class="px-3 py-3">{{ localized_text('Durum', 'Status') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Neden', 'Reason') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Bitiþ', 'Expires') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Hit', 'Hits') }}</th>
                        <th class="px-3 py-3">{{ localized_text('Aksiyon', 'Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ipBans as $ipBan)
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-3 font-semibold text-slate-900">{{ $ipBan->ip_address }}</td>
                            <td class="px-3 py-3">
                                @if ($ipBan->is_active)
                                    <span class="rounded-full bg-rose-100 px-2 py-1 text-xs font-semibold text-rose-700">{{ localized_text('Aktif Ban', 'Active Ban') }}</span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">{{ localized_text('Pasif', 'Inactive') }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-slate-700">{{ $ipBan->reason ?: '-' }}</td>
                            <td class="px-3 py-3 text-slate-700">{{ $ipBan->expires_at ? \Carbon\Carbon::parse($ipBan->getRawOriginal('expires_at'), 'UTC')->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i') : '-' }}</td>
                            <td class="px-3 py-3 text-slate-700">{{ number_format((int) $ipBan->hit_count, 0, ',', '.') }}</td>
                            <td class="px-3 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('admin.users.ip-bans.update', $ipBan) }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="ip_page" value="{{ $ipBans->currentPage() }}">
                                        <input type="hidden" name="reason" value="{{ $ipBan->reason }}">
                                        <input type="hidden" name="expires_at" value="{{ $ipBan->expires_at?->format('Y-m-d H:i:s') }}">
                                        <input type="hidden" name="is_active" value="{{ $ipBan->is_active ? 0 : 1 }}">
                                        <button type="submit" class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700">
                                            {{ $ipBan->is_active ? localized_text('Pasif Yap', 'Deactivate') : localized_text('Aktif Yap', 'Activate') }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.users.ip-bans.destroy', $ipBan) }}" onsubmit="return confirm('{{ localized_text('IP ban kaydý silinsin mi?', 'Delete this IP ban record?') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="ip_page" value="{{ $ipBans->currentPage() }}">
                                        <button type="submit" class="rounded-lg border border-rose-300 bg-white px-3 py-1.5 text-xs font-semibold text-rose-700">
                                            {{ localized_text('Sil', 'Delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-sm text-slate-500">
                                {{ localized_text('IP ban kaydý bulunmuyor.', 'No IP ban records found.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $ipBans->links() }}
        </div>
    </section>
@endsection




