@extends('layouts.admin')

@section('content')
    <section class="mb-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="section-title">{{ localized_text('Kur ve Piyasa Verileri', 'Rates and Market Data') }}</h1>
                <p class="mt-2 text-sm text-slate-600">
                    {{ localized_text('Finans API verilerini listeleyin, filtreleyin ve manuel olarak güncelleyin.', 'List, filter and manually refresh market records from API.') }}
                </p>
            </div>
            <form method="POST" action="{{ route('admin.quotes.fetch-now') }}">
                @csrf
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                    {{ localized_text('Veriyi Þimdi Çek', 'Fetch Data Now') }}
                </button>
            </form>
        </div>
    </section>

    <section class="mb-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.quotes.index') }}" class="grid gap-4 md:grid-cols-4">
            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Tip', 'Type') }}</label>
                <select name="type" class="w-full rounded-xl border-slate-300 text-sm">
                    <option value="">{{ localized_text('Tümü', 'All') }}</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Kod Ara', 'Search Symbol') }}</label>
                <input
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="USD, GRA, BTC..."
                    class="w-full rounded-xl border-slate-300 text-sm"
                >
            </div>
            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-slate-500">{{ localized_text('Grafik Sembolü', 'Chart Symbol') }}</label>
                <select name="symbol" class="w-full rounded-xl border-slate-300 text-sm">
                    @foreach ($symbols as $symbol)
                        <option value="{{ $symbol }}" @selected($selectedSymbol === $symbol)>{{ market_display_code($symbol) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                    {{ localized_text('Filtrele', 'Filter') }}
                </button>
            </div>
        </form>
    </section>

    <section class="mb-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="mb-4 text-lg font-bold text-slate-900">{{ market_display_code($selectedSymbol) }} {{ localized_text('Son Hareketler', 'Recent Moves') }}</h2>
        <div class="h-72">
            <canvas id="adminHistoryChart"></canvas>
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-4 shadow-sm md:p-6">
        <div class="space-y-2 responsive-mobile-only">
            @foreach ($latestRecords as $record)
                @php
                    $change = (float) ($record->change_rate ?? 0);
                @endphp
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-bold text-slate-900">{{ market_display_code($record->code) }}</p>
                            <p class="text-xs text-slate-500">{{ $record->name }}</p>
                        </div>
                        <span class="{{ $change > 0 ? 'trend-up' : ($change < 0 ? 'trend-down' : 'trend-flat') }}">{{ format_change_percent($change) }}</span>
                    </div>
                    <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-slate-700">
                        <p>{{ localized_text('Tip', 'Type') }}: <strong>{{ $record->type }}</strong></p>
                        <p>{{ localized_text('Alýþ', 'Buying') }}: <strong>{{ format_market_value($record->buying, $record->code, $record->type) }}</strong></p>
                        <p>{{ localized_text('Satýþ', 'Selling') }}: <strong>{{ format_market_value($record->selling, $record->code, $record->type) }}</strong></p>
                        <p>{{ localized_text('Son Çekim', 'Last Pull') }}: <strong>{{ $record->fetched_at_istanbul?->format('d.m.Y H:i') }}</strong></p>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="responsive-desktop-only overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-3 py-2">{{ localized_text('Kod', 'Code') }}</th>
                        <th class="px-3 py-2">{{ localized_text('Ad', 'Name') }}</th>
                        <th class="px-3 py-2">{{ localized_text('Tip', 'Type') }}</th>
                        <th class="px-3 py-2">{{ localized_text('Alýþ', 'Buying') }}</th>
                        <th class="px-3 py-2">{{ localized_text('Satýþ', 'Selling') }}</th>
                        <th class="px-3 py-2">{{ localized_text('Deðiþim', 'Change') }}</th>
                        <th class="px-3 py-2">{{ localized_text('Son Çekim', 'Last Pull') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestRecords as $record)
                        @php
                            $change = (float) ($record->change_rate ?? 0);
                        @endphp
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2 font-bold">{{ market_display_code($record->code) }}</td>
                            <td class="px-3 py-2">{{ $record->name }}</td>
                            <td class="px-3 py-2">{{ $record->type }}</td>
                            <td class="px-3 py-2">{{ format_market_value($record->buying, $record->code, $record->type) }}</td>
                            <td class="px-3 py-2">{{ format_market_value($record->selling, $record->code, $record->type) }}</td>
                            <td class="px-3 py-2">
                                <span class="{{ $change > 0 ? 'trend-up' : ($change < 0 ? 'trend-down' : 'trend-flat') }}">{{ format_change_percent($change) }}</span>
                            </td>
                            <td class="px-3 py-2">{{ $record->fetched_at_istanbul?->format('d.m.Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-4">
        {{ $latestRecords->links() }}
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const historySeries = @json($historySeries);
        const labels = historySeries.map((point) => point.time);
        const values = historySeries.map((point) => point.price);

        const canvas = document.getElementById('adminHistoryChart');
        if (canvas && values.length > 0) {
            new Chart(canvas, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: @json(market_display_code($selectedSymbol)),
                        data: values,
                        borderColor: '#0f766e',
                        backgroundColor: 'rgba(15, 118, 110, 0.15)',
                        tension: 0.3,
                        fill: true,
                        pointRadius: 0,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                },
            });
        }
    </script>
@endpush



