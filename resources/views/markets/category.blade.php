@extends('layouts.public')

@push('head')
    <style>
        .market-main-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }

        @media (min-width: 768px) {
            .market-main-row {
                grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
                align-items: start;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $trendClass = static fn (?float $change): string => $change > 0 ? 'trend-up' : ($change < 0 ? 'trend-down' : 'trend-flat');
        $title = localized_text($config['title_tr'] ?? '', $config['title_en'] ?? '');
        $subtitle = localized_text($config['subtitle_tr'] ?? '', $config['subtitle_en'] ?? '');
        $badge = localized_text($config['badge_tr'] ?? '', $config['badge_en'] ?? '');
        $lastUpdate = $latestFetchedAt?->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i') ?? '-';
        $mood = match (true) {
            $stats['positive_ratio'] >= 60 => localized_text('Piyasa momentumu güçlü', 'Strong market momentum'),
            $stats['positive_ratio'] >= 45 => localized_text('Piyasa dengeli', 'Balanced market'),
            default => localized_text('Piyasa baskısı zayıf', 'Weak market pressure'),
        };
        $statCards = [
            [
                'label' => localized_text('Toplam Varlık', 'Total Assets'),
                'value' => number_format($stats['total'], 0, ',', '.'),
                'hint' => localized_text('Bu kategoride takip edilen toplam varlık adedi.', 'Total number of tracked assets in this category.'),
                'card_class' => 'border-slate-200 bg-white',
                'label_class' => 'text-slate-700',
                'value_class' => 'text-slate-900',
                'icon_class' => 'border-slate-300 text-slate-600 hover:bg-slate-100',
                'hint_class' => 'border-slate-200 bg-white text-slate-700',
            ],
            [
                'label' => localized_text('Yükselen', 'Gainers'),
                'value' => number_format($stats['positive'], 0, ',', '.'),
                'hint' => localized_text('Son snapshot verisinde değişimi pozitif olan varlık adedi.', 'Count of assets with positive change in the latest snapshot.'),
                'card_class' => 'border-emerald-300 bg-white',
                'label_class' => 'text-emerald-800',
                'value_class' => 'text-slate-900',
                'icon_class' => 'border-emerald-300 text-emerald-700 hover:bg-emerald-100',
                'hint_class' => 'border-emerald-200 bg-white text-emerald-900',
            ],
            [
                'label' => localized_text('Düşen', 'Decliners'),
                'value' => number_format($stats['negative'], 0, ',', '.'),
                'hint' => localized_text('Son snapshot verisinde değişimi negatif olan varlık adedi.', 'Count of assets with negative change in the latest snapshot.'),
                'card_class' => 'border-rose-300 bg-white',
                'label_class' => 'text-rose-800',
                'value_class' => 'text-slate-900',
                'icon_class' => 'border-rose-300 text-rose-700 hover:bg-rose-100',
                'hint_class' => 'border-rose-200 bg-white text-rose-900',
            ],
            [
                'label' => localized_text('Pozitif Oran', 'Positive Ratio'),
                'value' => format_localized_number($stats['positive_ratio'], 2).'%',
                'hint' => localized_text('Yükselen varlıkların toplam varlıklara oranı.', 'Ratio of gainers to all assets.'),
                'card_class' => 'border-slate-200 bg-white',
                'label_class' => 'text-slate-700',
                'value_class' => 'text-slate-900',
                'icon_class' => 'border-slate-300 text-slate-600 hover:bg-slate-100',
                'hint_class' => 'border-slate-200 bg-white text-slate-700',
            ],
            [
                'label' => localized_text('Ort. Değişim', 'Avg Change'),
                'value' => format_change_percent($stats['avg_change']),
                'hint' => localized_text('Kategorideki ortalama yüzde değişim değeri.', 'Average percentage change across this category.'),
                'card_class' => 'border-slate-200 bg-white',
                'label_class' => 'text-slate-700',
                'value_class' => 'text-slate-900',
                'icon_class' => 'border-slate-300 text-slate-600 hover:bg-slate-100',
                'hint_class' => 'border-slate-200 bg-white text-slate-700',
            ],
            [
                'label' => localized_text('24 Saat Kayıt', '24h Records'),
                'value' => number_format($stats['last24_count'], 0, ',', '.'),
                'hint' => localized_text('Son 24 saatte bu kategori için kaydedilen toplam veri satırı.', 'Total record rows stored for this category in the last 24 hours.'),
                'card_class' => 'border-slate-200 bg-white',
                'label_class' => 'text-slate-700',
                'value_class' => 'text-slate-900',
                'icon_class' => 'border-slate-300 text-slate-600 hover:bg-slate-100',
                'hint_class' => 'border-slate-200 bg-white text-slate-700',
            ],
        ];
    @endphp

    <section class="market-hero-card relative mb-4 overflow-hidden rounded-2xl p-4 md:p-6">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r {{ $config['gradient'] ?? 'from-slate-700 via-slate-800 to-slate-900' }}"></div>

        <div class="relative flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="market-hero-badge inline-flex rounded-full border px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.14em]">
                    {{ $badge }}
                </p>
                <h1 class="market-hero-title mt-2 text-2xl font-black leading-tight md:text-3xl">{{ $title }}</h1>
                <p class="market-hero-subtitle mt-1 max-w-3xl text-xs md:text-sm">{{ $subtitle }}</p>
            </div>

            <div class="grid gap-2 text-[11px] font-semibold">
                <span class="market-hero-pill rounded-full border px-3 py-1.5">
                    {{ __('site.last_update') }}: <strong class="ml-1">{{ $lastUpdate }}</strong>
                </span>
                <span class="market-hero-pill rounded-full border px-3 py-1.5">
                    {{ localized_text('Durum', 'Status') }}: <strong class="ml-1">{{ $mood }}</strong>
                </span>
            </div>
        </div>
    </section>

    @if (!empty($config['ad_slot_top']) && ad_slot($config['ad_slot_top']) !== '')
        <section class="mb-4">
            <div class="justify-items-center">{!! ad_slot($config['ad_slot_top']) !!}</div>
        </section>
    @endif

    <section class="mb-4">
        <div class="grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($statCards as $card)
                <article
                    x-data="{
                        infoOpen: false,
                        popoverX: 12,
                        popoverY: 12,
                        placeAbove: true,
                        openInfo(event) {
                            const rect = event.currentTarget.getBoundingClientRect();
                            const popoverWidth = 256;
                            const popoverHeight = 96;
                            const margin = 12;

                            this.popoverX = Math.min(
                                Math.max(margin, rect.right - popoverWidth),
                                window.innerWidth - popoverWidth - margin
                            );

                            if (rect.top > popoverHeight + 24) {
                                this.placeAbove = true;
                                this.popoverY = rect.top - 8;
                            } else {
                                this.placeAbove = false;
                                this.popoverY = rect.bottom + 8;
                            }

                            this.infoOpen = true;
                        },
                        closeInfo() {
                            this.infoOpen = false;
                        },
                    }"
                    class="relative rounded-xl border p-3 shadow-sm {{ $card['card_class'] }}"
                >
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-[0.12em] {{ $card['label_class'] }}">
                            {{ $card['label'] }}
                        </p>
                        <button
                            type="button"
                            @click.stop="infoOpen ? closeInfo() : openInfo($event)"
                            class="inline-flex h-5 w-5 items-center justify-center rounded-full border text-[11px] font-extrabold leading-none transition {{ $card['icon_class'] }}"
                            aria-label="{{ localized_text('Açıklamayı göster', 'Show description') }}"
                            :aria-expanded="infoOpen ? 'true' : 'false'"
                        >
                            !
                        </button>
                    </div>

                    <p class="mt-1 text-xl font-extrabold {{ $card['value_class'] }}">{{ $card['value'] }}</p>

                    <template x-teleport="body">
                        <div
                            x-show="infoOpen"
                            x-transition.opacity.duration.120ms
                            class="fixed inset-0 z-[150]"
                            @click="closeInfo()"
                            @keydown.escape.window="closeInfo()"
                            style="display: none;"
                        >
                            <div
                                class="fixed w-64 max-w-[calc(100vw-1rem)] rounded-lg border px-2 py-2 text-[11px] font-semibold leading-relaxed shadow-2xl {{ $card['hint_class'] }}"
                                :class="placeAbove ? '-translate-y-full' : ''"
                                :style="`left:${popoverX}px; top:${popoverY}px;`"
                                @click.stop
                            >
                                {{ $card['hint'] }}
                            </div>
                        </div>
                    </template>
                </article>
            @endforeach
        </div>
    </section>

    <section class="market-main-row">
        <article class="min-w-0 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm md:p-4">
            <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
                <h2 class="text-base font-black text-slate-900">{{ localized_text('Fiyat Listesi ve Trend', 'Price List and Trend') }}</h2>
                @if ($chartSymbols->isNotEmpty())
                    <select id="marketTrendSymbol" class="w-full rounded-lg border-slate-300 bg-white px-2 py-1 text-xs font-semibold sm:w-auto">
                        @foreach ($chartSymbols as $symbol)
                            <option value="{{ $symbol }}">{{ market_display_code($symbol) }}</option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div class="mb-3 h-44 rounded-xl border border-slate-200 bg-slate-50 p-2 sm:h-48 md:h-56">
                <canvas id="marketTrendChart"></canvas>
            </div>

            <div class="overflow-hidden rounded-xl border border-slate-200">
                <div class="responsive-mobile-only max-h-[54vh] space-y-2 overflow-y-auto p-2">
                    @forelse ($records as $record)
                        <article class="rounded-lg border border-slate-200 bg-white px-2 py-2">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900">{{ market_display_code($record->code) }}</p>
                                    <p class="truncate break-words text-xs text-slate-500">{{ $record->name }}</p>
                                </div>
                                <span class="{{ $trendClass($record->change_rate) }}">{{ format_change_percent($record->change_rate) }}</span>
                            </div>
                            <p class="mt-1 text-sm font-semibold text-slate-800">
                                {{ format_market_value($record->effective_price, $record->code, $record->type) }}
                            </p>
                        </article>
                    @empty
                        <p class="px-2 py-4 text-center text-sm text-slate-500">
                            {{ localized_text('Henüz veri bulunmuyor.', 'No data available yet.') }}
                        </p>
                    @endforelse
                </div>

                <div class="responsive-desktop-only max-h-[62vh] overflow-x-auto overflow-y-auto">
                    <table class="w-full min-w-[620px] table-auto text-xs md:text-sm">
                        <thead class="sticky top-0 z-10 bg-slate-100 text-slate-700">
                            <tr>
                                <th class="px-2 py-2 text-left font-bold">{{ __('site.code') }}</th>
                                <th class="px-2 py-2 text-left font-bold">{{ __('site.name') }}</th>
                                <th class="px-2 py-2 text-left font-bold">{{ __('site.price') }}</th>
                                <th class="px-2 py-2 text-left font-bold">{{ __('site.change') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $record)
                                <tr class="border-t border-slate-100">
                                    <td class="whitespace-nowrap px-2 py-2 font-bold text-slate-900">{{ market_display_code($record->code) }}</td>
                                    <td class="px-2 py-2 text-slate-700">{{ $record->name }}</td>
                                    <td class="whitespace-nowrap px-2 py-2 font-semibold text-slate-800">{{ format_market_value($record->effective_price, $record->code, $record->type) }}</td>
                                    <td class="whitespace-nowrap px-2 py-2">
                                        <span class="{{ $trendClass($record->change_rate) }}">{{ format_change_percent($record->change_rate) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-2 py-4 text-center text-sm text-slate-500">
                                        {{ localized_text('Henüz veri bulunmuyor.', 'No data available yet.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </article>

        <article class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-sm md:p-4">
            <div class="mb-3 flex items-center justify-between gap-2">
                <h2 class="text-base font-black text-slate-900">{{ localized_text('Öne Çıkanlar', 'Highlights') }}</h2>
                <span class="rounded-full border px-2 py-1 text-[10px] font-bold {{ $config['chip'] ?? '' }}">
                    {{ localized_text('Anlık', 'Live') }}
                </span>
            </div>

            <div class="grid gap-2 sm:grid-cols-2 md:grid-cols-1">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-[10px] font-bold uppercase text-slate-500">{{ localized_text('En Güçlü Yükseliş', 'Top Gainer') }}</p>
                    @if ($topGainer)
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ market_display_code($topGainer->code) }} <span class="font-semibold text-slate-600">· {{ $topGainer->name }}</span></p>
                        <span class="mt-1 inline-flex {{ $trendClass($topGainer->change_rate) }}">{{ format_change_percent($topGainer->change_rate) }}</span>
                    @else
                        <p class="mt-1 text-sm text-slate-500">-</p>
                    @endif
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-[10px] font-bold uppercase text-slate-500">{{ localized_text('En Sert Düşüş', 'Top Loser') }}</p>
                    @if ($topLoser)
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ market_display_code($topLoser->code) }} <span class="font-semibold text-slate-600">· {{ $topLoser->name }}</span></p>
                        <span class="mt-1 inline-flex {{ $trendClass($topLoser->change_rate) }}">{{ format_change_percent($topLoser->change_rate) }}</span>
                    @else
                        <p class="mt-1 text-sm text-slate-500">-</p>
                    @endif
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-[10px] font-bold uppercase text-slate-500">{{ localized_text('En Yüksek Fiyat', 'Highest Price') }}</p>
                    @if ($highestPrice)
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ market_display_code($highestPrice->code) }} <span class="font-semibold text-slate-600">· {{ $highestPrice->name }}</span></p>
                        <p class="mt-1 text-xs font-bold text-slate-800">{{ format_market_value($highestPrice->effective_price, $highestPrice->code, $highestPrice->type) }}</p>
                    @else
                        <p class="mt-1 text-sm text-slate-500">-</p>
                    @endif
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-[10px] font-bold uppercase text-slate-500">{{ localized_text('En Düşük Fiyat', 'Lowest Price') }}</p>
                    @if ($lowestPrice)
                        <p class="mt-1 text-sm font-extrabold text-slate-900">{{ market_display_code($lowestPrice->code) }} <span class="font-semibold text-slate-600">· {{ $lowestPrice->name }}</span></p>
                        <p class="mt-1 text-xs font-bold text-slate-800">{{ format_market_value($lowestPrice->effective_price, $lowestPrice->code, $lowestPrice->type) }}</p>
                    @else
                        <p class="mt-1 text-sm text-slate-500">-</p>
                    @endif
                </div>
            </div>

            <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50 p-2">
                <p class="mb-1 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                    {{ localized_text('Hareket Yoğunluğu', 'Movement Intensity') }}
                </p>
                <div class="h-52">
                    <canvas id="changeLeaderChart"></canvas>
                </div>
            </div>
        </article>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const leaderSeries = @json(
            $changeLeaders->map(fn ($record) => [
                'code' => market_display_code($record->code),
                'change' => (float) ($record->change_rate ?? 0),
            ])->values()->all()
        );
        const trendSymbols = @json($chartSymbols->values()->all());
        const trendSymbolLabels = @json(
            $chartSymbols->mapWithKeys(fn (string $symbol): array => [$symbol => market_display_code($symbol)])->all()
        );
        const trendChartBase = @json(url('/api/chart'));
        const trendChartColor = @json($config['chart_color'] ?? '#0f766e');
        const currentLocale = @json(app()->getLocale() === 'en' ? 'en-US' : 'tr-TR');
        const isCompactViewport = () => window.matchMedia('(max-width: 1023px)').matches;

        const leaderCanvas = document.getElementById('changeLeaderChart');
        const trendCanvas = document.getElementById('marketTrendChart');
        const trendSelect = document.getElementById('marketTrendSymbol');
        let trendChart;

        if (leaderCanvas && leaderSeries.length > 0) {
            const compact = isCompactViewport();
            new Chart(leaderCanvas, {
                type: 'bar',
                data: {
                    labels: leaderSeries.map((item) => item.code),
                    datasets: [{
                        label: @json(localized_text('Değişim %', 'Change %')),
                        data: leaderSeries.map((item) => item.change),
                        borderRadius: 8,
                        backgroundColor: leaderSeries.map((item) => item.change >= 0 ? 'rgba(16, 185, 129, 0.75)' : 'rgba(244, 63, 94, 0.75)'),
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        x: {
                            ticks: {
                                font: { size: compact ? 10 : 11 },
                                autoSkip: true,
                                maxTicksLimit: compact ? 4 : 8,
                            },
                        },
                        y: {
                            ticks: {
                                callback: (value) => `${value}%`,
                                font: { size: compact ? 10 : 11 },
                                maxTicksLimit: compact ? 5 : 8,
                            },
                        },
                    },
                },
            });
        }

        async function fetchTrend(symbol) {
            const response = await fetch(`${trendChartBase}/${symbol}?hours=120`, {
                headers: { 'Accept': 'application/json' },
            });

            if (!response.ok) {
                return [];
            }

            const payload = await response.json();
            return payload.points || [];
        }

        function formatTrendValue(value) {
            const numeric = Number(value || 0);
            const digits = numeric >= 1000 ? 2 : (numeric >= 1 ? 4 : 6);

            return numeric.toLocaleString(currentLocale, {
                minimumFractionDigits: 2,
                maximumFractionDigits: digits,
            });
        }

        async function renderTrend(symbol) {
            if (!trendCanvas || !symbol) return;

            const points = await fetchTrend(symbol);
            const labels = points.map((point) => point.time);
            const values = points.map((point) => point.price);
            const compact = isCompactViewport();

            if (trendChart) {
                trendChart.data.labels = labels;
                trendChart.data.datasets[0].label = trendSymbolLabels[symbol] || symbol;
                trendChart.data.datasets[0].data = values;
                trendChart.options.plugins.legend.display = !compact;
                trendChart.options.scales.x.ticks.maxTicksLimit = compact ? 4 : 10;
                trendChart.options.scales.y.ticks.maxTicksLimit = compact ? 5 : 9;
                trendChart.update();
                return;
            }

            trendChart = new Chart(trendCanvas, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: trendSymbolLabels[symbol] || symbol,
                        data: values,
                        borderColor: trendChartColor,
                        backgroundColor: `${trendChartColor}22`,
                        fill: true,
                        tension: 0.32,
                        pointRadius: 0,
                        borderWidth: 2,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: !compact },
                    },
                    scales: {
                        x: {
                            ticks: {
                                font: { size: compact ? 9 : 10 },
                                autoSkip: true,
                                maxTicksLimit: compact ? 4 : 10,
                            },
                        },
                        y: {
                            ticks: {
                                callback: (value) => `${formatTrendValue(value)} \u20BA`,
                                font: { size: compact ? 9 : 10 },
                                maxTicksLimit: compact ? 5 : 9,
                            },
                        },
                    },
                },
            });
        }

        if (trendSelect) {
            renderTrend(trendSelect.value);
            trendSelect.addEventListener('change', (event) => renderTrend(event.target.value));
        } else if (trendSymbols.length > 0) {
            renderTrend(trendSymbols[0]);
        }

        let trendResizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(trendResizeTimer);
            trendResizeTimer = setTimeout(() => {
                if (trendSelect?.value) {
                    renderTrend(trendSelect.value);
                    return;
                }

                if (trendSymbols.length > 0) {
                    renderTrend(trendSymbols[0]);
                }
            }, 180);
        });
    </script>
@endpush

