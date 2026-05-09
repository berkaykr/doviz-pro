@extends('layouts.admin')

@section('content')
    @php
        $lastPull = $lastFetchedAt
            ? $lastFetchedAt->format('d.m.Y H:i')
            : '-';
    @endphp

    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-r from-indigo-700 via-blue-700 to-cyan-700 p-6 text-white shadow-sm sm:p-8">
        <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-white/15 blur-2xl"></div>
        <div class="absolute -left-10 bottom-0 h-36 w-36 rounded-full bg-cyan-300/20 blur-2xl"></div>

        <div class="relative flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-white/80">{{ localized_text('Yönetim Paneli', 'Admin Dashboard') }}</p>
                <h1 class="mt-2 text-3xl font-black leading-tight sm:text-4xl">{{ localized_text('Sistem Genel Durum', 'System Overview') }}</h1>
                <p class="mt-2 max-w-2xl text-sm text-white/90 sm:text-base">
                    {{ localized_text('Veri akýþýný, içerik yönetimini ve API kullanýmýný tek ekrandan takip edin.', 'Monitor data flow, content management and API usage from one screen.') }}
                </p>
            </div>

            <div class="rounded-2xl border border-white/25 bg-white/10 px-4 py-3 text-sm font-semibold">
                <p class="text-white/75">{{ localized_text('Son Veri Çekimi', 'Last Data Pull') }}</p>
                <p class="mt-1 text-lg font-extrabold">{{ $lastPull }}</p>
            </div>
        </div>
    </section>

    <section class="mt-6 grid gap-4 sm:grid-cols-2 2xl:grid-cols-4">
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Toplam Kayýt', 'Total Records') }}</p>
            <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($allRecordsCount, 0, ',', '.') }}</p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Son Snapshot', 'Latest Snapshot') }}</p>
            <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($latestSnapshotCount, 0, ',', '.') }}</p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('24 Saatlik Kayýt', '24h Records') }}</p>
            <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($recordsLast24h, 0, ',', '.') }}</p>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Aktif Reklam Slotu', 'Active Ad Slots') }}</p>
            <p class="mt-2 text-3xl font-black text-slate-900">{{ number_format($activeAdsCount, 0, ',', '.') }}</p>
        </article>
    </section>

    <section class="mt-6 grid gap-5 xl:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)]">
        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-extrabold text-slate-900">{{ localized_text('Sistem Detayý', 'System Details') }}</h2>

            <div class="mt-4 space-y-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Son Veri Çekim Zamaný', 'Last Data Pull Time') }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ $lastPull }}</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Bilgi Sayfasý Sayýsý', 'Info Page Count') }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">{{ number_format($pagesCount, 0, ',', '.') }}</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Günlük Hareket Özeti', 'Daily Movement Summary') }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        {{ localized_text('Son 24 saatte', 'In the last 24 hours') }} {{ number_format($recordsLast24h, 0, ',', '.') }} {{ localized_text('kayýt iþlendi.', 'records were processed.') }}
                    </p>
                </div>
            </div>
        </article>

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-extrabold text-slate-900">{{ localized_text('Hýzlý Ýþlemler', 'Quick Actions') }}</h2>
            <div class="mt-4 grid gap-3 text-sm font-semibold">
                <a href="{{ route('admin.quotes.index') }}" class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-slate-800 transition hover:border-indigo-300 hover:bg-indigo-50">
                    {{ localized_text('Kurlarý görüntüle ve manuel veri çek', 'Open rates and trigger manual fetch') }}
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-slate-800 transition hover:border-indigo-300 hover:bg-indigo-50">
                    {{ localized_text('Logo, SEO ve site tasarým ayarlarý', 'Branding, SEO and site design settings') }}
                </a>
                <a href="{{ route('admin.ads.index') }}" class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-slate-800 transition hover:border-indigo-300 hover:bg-indigo-50">
                    {{ localized_text('Reklam slotlarýný yönet', 'Manage ad slots') }}
                </a>
                <a href="{{ route('admin.api.index') }}" class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-slate-800 transition hover:border-indigo-300 hover:bg-indigo-50">
                    {{ localized_text('API limitleri ve kullanýcý eriþimleri', 'API limits and user access') }}
                </a>
                <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-slate-800 transition hover:border-indigo-300 hover:bg-indigo-50">
                    {{ localized_text('Kullanýcýlarý düzenle, banla ve IP ban yönet', 'Manage users, bans and IP bans') }}
                </a>
                <a href="{{ route('admin.pages.index') }}" class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-slate-800 transition hover:border-indigo-300 hover:bg-indigo-50">
                    {{ localized_text('Bilgi sayfalarýný düzenle', 'Manage information pages') }}
                </a>
            </div>
        </article>
    </section>
@endsection



