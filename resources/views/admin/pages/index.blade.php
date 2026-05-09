@extends('layouts.admin')

@section('content')
    <section class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="section-title">{{ localized_text('Bilgi Sayfaları', 'Info Pages') }}</h1>
            <p class="mt-2 text-sm text-slate-600">
                {{ localized_text('Frontend menüsünde görünen tüm içerik sayfalarını buradan yönetin.', 'Manage all public content pages from this panel.') }}
            </p>
        </div>
        <a href="{{ route('admin.pages.create') }}" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
            {{ localized_text('Yeni Sayfa', 'New Page') }}
        </a>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm md:p-6">
        <div class="space-y-2 responsive-mobile-only">
            @foreach ($pages as $page)
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-semibold text-slate-900">{{ $page->title_tr }}</p>
                        <span class="{{ $page->is_active ? 'trend-up' : 'trend-down' }}">
                            {{ $page->is_active ? localized_text('Aktif', 'Active') : localized_text('Pasif', 'Passive') }}
                        </span>
                    </div>
                    <p class="mt-1 font-mono text-xs text-slate-500">{{ $page->slug }}</p>
                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-slate-700">
                        <p>{{ localized_text('Konum', 'Position') }}: <strong>{{ $page->menu_position === 'footer' ? localized_text('Alt Menü', 'Footer') : localized_text('Üst Menü', 'Header') }}</strong></p>
                        <p>{{ localized_text('Sıra', 'Order') }}: <strong>{{ $page->sort_order }}</strong></p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <a href="{{ route('admin.pages.edit', $page) }}" class="rounded-lg border border-slate-300 px-3 py-1 text-xs font-semibold text-slate-700">
                            {{ localized_text('Düzenle', 'Edit') }}
                        </a>
                        <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm(@js(localized_text('Sayfa silinsin mi?', 'Delete this page?')));">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-300 px-3 py-1 text-xs font-semibold text-rose-700">
                                {{ localized_text('Sil', 'Delete') }}
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="responsive-desktop-only overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-3 py-2">Slug</th>
                        <th class="px-3 py-2">{{ localized_text('Başlık (TR)', 'Title (TR)') }}</th>
                        <th class="px-3 py-2">{{ localized_text('Konum', 'Position') }}</th>
                        <th class="px-3 py-2">{{ localized_text('Sıra', 'Order') }}</th>
                        <th class="px-3 py-2">{{ localized_text('Durum', 'Status') }}</th>
                        <th class="px-3 py-2">{{ localized_text('İşlem', 'Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pages as $page)
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2 font-mono text-xs">{{ $page->slug }}</td>
                            <td class="px-3 py-2 font-semibold text-slate-800">{{ $page->title_tr }}</td>
                            <td class="px-3 py-2">
                                <span class="{{ $page->menu_position === 'footer' ? 'trend-down' : 'trend-up' }}">
                                    {{ $page->menu_position === 'footer' ? localized_text('Alt Menü', 'Footer') : localized_text('Üst Menü', 'Header') }}
                                </span>
                            </td>
                            <td class="px-3 py-2">{{ $page->sort_order }}</td>
                            <td class="px-3 py-2">
                                <span class="{{ $page->is_active ? 'trend-up' : 'trend-down' }}">
                                    {{ $page->is_active ? localized_text('Aktif', 'Active') : localized_text('Pasif', 'Passive') }}
                                </span>
                            </td>
                            <td class="px-3 py-2">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="rounded-lg border border-slate-300 px-3 py-1 text-xs font-semibold text-slate-700">
                                        {{ localized_text('Düzenle', 'Edit') }}
                                    </a>
                                    <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm(@js(localized_text('Sayfa silinsin mi?', 'Delete this page?')));">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-rose-300 px-3 py-1 text-xs font-semibold text-rose-700">
                                            {{ localized_text('Sil', 'Delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-4">
        {{ $pages->links() }}
    </div>
@endsection

