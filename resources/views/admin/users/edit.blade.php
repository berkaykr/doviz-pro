@extends('layouts.admin')

@section('content')
    @php
        $lastUsedAt = $stats['last_used_at']
            ? \Carbon\Carbon::parse($stats['last_used_at'], 'UTC')->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i')
            : '-';
        $isEditingCurrentUser = auth()->id() === $user->id;
    @endphp

    <section class="mb-8 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="section-title">{{ localized_text('Kullanıcı Düzenle', 'Edit User') }}</h1>
            <p class="mt-2 text-sm text-slate-600">
                {{ localized_text('Kullanıcı bilgilerini ve yetkilerini bu sayfadan güncelleyebilirsiniz.', 'You can update user profile and permissions from this page.') }}
            </p>
        </div>
        <a
            href="{{ route('admin.users.index', ['search' => $search, 'page' => $page]) }}"
            class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
        >
            {{ localized_text('Listeye Dön', 'Back to List') }}
        </a>
    </section>

    <section class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Bugün İstek', 'Today Requests') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $stats['today_requests'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Toplam İstek', 'Total Requests') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">{{ number_format((int) $stats['total_requests'], 0, ',', '.') }}</p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Aktif / Toplam Key', 'Active / Total Keys') }}</p>
            <p class="mt-2 text-2xl font-black text-slate-900">
                {{ number_format((int) $stats['active_keys'], 0, ',', '.') }} / {{ number_format((int) $stats['total_keys'], 0, ',', '.') }}
            </p>
        </article>
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Son Kullanım', 'Last Usage') }}</p>
            <p class="mt-2 text-sm font-bold text-slate-900">{{ $lastUsedAt }}</p>
        </article>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @if ($isEditingCurrentUser)
            <div class="mb-4 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                {{ localized_text('Kendi hesabınızı düzenliyorsunuz. Admin yetkinizi kapatamaz veya kendinizi banlayamazsınız.', 'You are editing your own account. You cannot remove your admin role or ban yourself.') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="grid gap-4 lg:grid-cols-2">
            @csrf
            @method('PUT')
            <input type="hidden" name="search" value="{{ $search }}">
            <input type="hidden" name="page" value="{{ $page }}">

            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Ad Soyad', 'Full Name') }}</label>
                <input name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl border-slate-300 text-sm">
            </div>

            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('E-posta', 'Email') }}</label>
                <input name="email" value="{{ old('email', $user->email) }}" class="w-full rounded-xl border-slate-300 text-sm">
            </div>

            @if ($hasApiDailyLimitColumn)
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('API Günlük Limit', 'API Daily Limit') }}</label>
                    <input
                        type="number"
                        min="-1"
                        max="1000000"
                        name="api_daily_limit"
                        value="{{ old('api_daily_limit', $user->api_daily_limit) }}"
                        class="w-full rounded-xl border-slate-300 text-sm"
                    >
                    <p class="mt-1 text-[11px] text-slate-500">{{ localized_text('-1 = limitsiz', '-1 = unlimited') }}</p>
                </div>
            @endif

            @if ($hasBanColumns)
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Ban Nedeni', 'Ban Reason') }}</label>
                    <input name="ban_reason" value="{{ old('ban_reason', $user->ban_reason) }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
            @endif

            <div class="lg:col-span-2 grid gap-2 sm:grid-cols-2 xl:grid-cols-4">
                <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
                    <input type="checkbox" name="is_admin" value="1" @checked((bool) old('is_admin', $user->is_admin)) class="rounded border-slate-300">
                    {{ localized_text('Admin', 'Admin') }}
                </label>

                @if ($hasApiEnabledColumn)
                    <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
                        <input type="checkbox" name="api_enabled" value="1" @checked((bool) old('api_enabled', $user->api_enabled)) class="rounded border-slate-300">
                        {{ localized_text('API Açık', 'API Enabled') }}
                    </label>
                @endif

                @if ($hasBanColumns)
                    <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700">
                        <input type="checkbox" name="is_banned" value="1" @checked((bool) old('is_banned', $user->is_banned ?? false)) class="rounded border-slate-300">
                        {{ localized_text('Hesap Banlı', 'Account Banned') }}
                    </label>
                @endif
            </div>

            <div class="lg:col-span-2 flex flex-wrap items-center gap-2">
                <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">
                    {{ localized_text('Kullanıcıyı Kaydet', 'Save User') }}
                </button>
                <a
                    href="{{ route('admin.users.index', ['search' => $search, 'page' => $page]) }}"
                    class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    {{ localized_text('İptal', 'Cancel') }}
                </a>
            </div>
        </form>
    </section>
@endsection


