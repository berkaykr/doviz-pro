@extends('layouts.public')

@section('content')
    @php
        $trendClass = static fn (?float $change): string => $change > 0 ? 'trend-up' : ($change < 0 ? 'trend-down' : 'trend-flat');
        $heroClass = match ($heroStyle) {
            'contrast' => 'hero-contrast',
            'minimal' => 'hero-minimal',
            default => 'hero-modern',
        };
        $heroBadge = localized_text(setting('home_hero_badge_tr', __('site.hero_badge_default')), setting('home_hero_badge_en', __('site.hero_badge_default')));
        $heroSubtitle = localized_text(setting('home_hero_subtitle_tr', __('site.hero_subtitle_default')), setting('home_hero_subtitle_en', __('site.hero_subtitle_default')));
        $chartTitle = localized_text(setting('home_chart_title_tr', __('site.chart_title_default')), setting('home_chart_title_en', __('site.chart_title_default')));
        $currenciesTitle = localized_text(setting('home_currencies_title_tr', __('site.currencies_title_default')), setting('home_currencies_title_en', __('site.currencies_title_default')));
        $goldsTitle = localized_text(setting('home_golds_title_tr', __('site.golds_title_default')), setting('home_golds_title_en', __('site.golds_title_default')));
        $cryptosTitle = localized_text(setting('home_cryptos_title_tr', __('site.cryptos_title_default')), setting('home_cryptos_title_en', __('site.cryptos_title_default')));
    @endphp

    <section class="{{ $heroClass }} mb-8 overflow-hidden rounded-3xl p-6 text-white shadow-xl md:p-10">
        <div class="grid gap-8">
            <div>
                <p class="mb-2 inline-flex rounded-full bg-white/20 px-3 py-1 text-xs font-bold uppercase tracking-widest">
                    {{ $heroBadge }}
                </p>
                <p class="max-w-2xl text-sm text-white/90 md:text-base">
                    {{ $heroSubtitle }}
                </p>
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <span class="inline-flex rounded-xl bg-white/10 px-4 py-2 text-sm">
                        {{ __('site.last_update') }}:
                        <strong id="homeSourceUpdatedAt" class="ml-2">
                            {{ $latestFetchedAt?->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i') ?? '-' }}
                        </strong>
                    </span>
                    <span class="inline-flex rounded-xl border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold">
                        {{ localized_text('Canlı Yenileme', 'Live Refresh') }}:
                        <strong id="homeLiveRefreshStatus" class="ml-2">
                            {{ localized_text('Bekleniyor', 'Waiting') }}
                        </strong>
                    </span>
                </div>
            </div>

            <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($heroCards as $card)
                    <article class="rate-card" data-home-item="{{ $card['code'] }}">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <p class="text-[11px] font-bold uppercase tracking-wider !text-slate-600">{{ market_display_code($card['code']) }}</p>
                                <h3 class="text-lg font-bold !text-slate-900">{{ $card['title'] }}</h3>
                            </div>
                            <span class="{{ $trendClass($card['change_rate']) }}" data-home-change="{{ $card['code'] }}">
                                {{ format_change_percent($card['change_rate']) }}
                            </span>
                        </div>
                        <p class="mt-3 text-lg font-extrabold !text-slate-900" data-home-price="{{ $card['code'] }}">
                            {{ format_market_value($card['price'], $card['code'], 'Currency') }}
                        </p>
                        <div class="mt-2 h-[72px]">
                            <canvas id="hero-chart-{{ $card['key'] }}" class="w-full h-full"></canvas>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if (ad_slot('home_top') !== '')
        <section class="mb-8">
            <div class="justify-items-center">{!! ad_slot('home_top') !!}</div>
        </section>
    @endif

    @if ($showTables)
        <section class="grid gap-6 xl:grid-cols-3">
            <article class="table-shell">
                <header class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <h3 class="font-bold text-slate-900">{{ $currenciesTitle }}</h3>
                </header>
                <div class="space-y-2 p-3 responsive-mobile-only">
                    @foreach ($currencies as $record)
                        <article data-home-item="{{ $record->code }}" class="rounded-xl border border-slate-200 bg-white p-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900">{{ market_display_code($record->code) }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $record->name }}</p>
                                </div>
                                <span class="{{ $trendClass($record->change_rate) }}" data-home-change="{{ $record->code }}">
                                    {{ format_change_percent($record->change_rate) }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm font-bold text-slate-800" data-home-price="{{ $record->code }}">
                                {{ format_market_value($record->effective_price, $record->code, $record->type) }}
                            </p>
                        </article>
                    @endforeach
                </div>
                <table class="responsive-desktop-table">
                    <thead>
                        <tr>
                            <th>{{ __('site.code') }}</th>
                            <th>{{ __('site.price') }}</th>
                            <th>{{ __('site.change') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($currencies as $record)
                            <tr data-home-item="{{ $record->code }}">
                                <td>
                                    <div class="font-bold">{{ market_display_code($record->code) }}</div>
                                    <div class="text-xs text-slate-500">{{ $record->name }}</div>
                                </td>
                                <td data-home-price="{{ $record->code }}">{{ format_market_value($record->effective_price, $record->code, $record->type) }}</td>
                                <td>
                                    <span class="{{ $trendClass($record->change_rate) }}" data-home-change="{{ $record->code }}">
                                        {{ format_change_percent($record->change_rate) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </article>

            <article class="table-shell">
                <header class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <h3 class="font-bold text-slate-900">{{ $goldsTitle }}</h3>
                </header>
                <div class="space-y-2 p-3 responsive-mobile-only">
                    @foreach ($golds as $record)
                        <article data-home-item="{{ $record->code }}" class="rounded-xl border border-slate-200 bg-white p-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900">{{ market_display_code($record->code) }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $record->name }}</p>
                                </div>
                                <span class="{{ $trendClass($record->change_rate) }}" data-home-change="{{ $record->code }}">
                                    {{ format_change_percent($record->change_rate) }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm font-bold text-slate-800" data-home-price="{{ $record->code }}">
                                {{ format_market_value($record->effective_price, $record->code, $record->type) }}
                            </p>
                        </article>
                    @endforeach
                </div>
                <table class="responsive-desktop-table">
                    <thead>
                        <tr>
                            <th>{{ __('site.code') }}</th>
                            <th>{{ __('site.price') }}</th>
                            <th>{{ __('site.change') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($golds as $record)
                            <tr data-home-item="{{ $record->code }}">
                                <td>
                                    <div class="font-bold">{{ market_display_code($record->code) }}</div>
                                    <div class="text-xs text-slate-500">{{ $record->name }}</div>
                                </td>
                                <td data-home-price="{{ $record->code }}">{{ format_market_value($record->effective_price, $record->code, $record->type) }}</td>
                                <td>
                                    <span class="{{ $trendClass($record->change_rate) }}" data-home-change="{{ $record->code }}">
                                        {{ format_change_percent($record->change_rate) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </article>

            <article class="table-shell">
                <header class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <h3 class="font-bold text-slate-900">{{ $cryptosTitle }}</h3>
                </header>
                <div class="space-y-2 p-3 responsive-mobile-only">
                    @foreach ($cryptos as $record)
                        <article data-home-item="{{ $record->code }}" class="rounded-xl border border-slate-200 bg-white p-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900">{{ market_display_code($record->code) }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ $record->name }}</p>
                                </div>
                                <span class="{{ $trendClass($record->change_rate) }}" data-home-change="{{ $record->code }}">
                                    {{ format_change_percent($record->change_rate) }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm font-bold text-slate-800" data-home-price="{{ $record->code }}">
                                {{ format_market_value($record->effective_price, $record->code, $record->type) }}
                            </p>
                        </article>
                    @endforeach
                </div>
                <table class="responsive-desktop-table">
                    <thead>
                        <tr>
                            <th>{{ __('site.code') }}</th>
                            <th>{{ __('site.price') }}</th>
                            <th>{{ __('site.change') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cryptos as $record)
                            <tr data-home-item="{{ $record->code }}">
                                <td>
                                    <div class="font-bold">{{ market_display_code($record->code) }}</div>
                                    <div class="text-xs text-slate-500">{{ $record->name }}</div>
                                </td>
                                <td data-home-price="{{ $record->code }}">{{ format_market_value($record->effective_price, $record->code, $record->type) }}</td>
                                <td>
                                    <span class="{{ $trendClass($record->change_rate) }}" data-home-change="{{ $record->code }}">
                                        {{ format_change_percent($record->change_rate) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </article>
        </section>
    @endif

    @if (ad_slot('home_middle') !== '')
        <section class="mt-8 mb-8">
            <div class="justify-items-center">{!! ad_slot('home_middle') !!}</div>
        </section>
    @endif

    @if ($showChart && $chartSymbols->isNotEmpty())
        <section class="mb-10 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm" style="margin-top: 4rem;">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 class="section-title">{{ $chartTitle }}</h2>
                <select id="chartSymbolSelect" class="rounded-xl border-slate-300 bg-white text-sm">
                    @foreach ($chartSymbols as $symbol)
                        <option value="{{ $symbol }}">{{ market_display_code($symbol) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="h-72">
                <canvas id="marketChart"></canvas>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const chartBaseUrl = @json(url('/api/chart'));
        const liveStatsUrl = @json(route('api.live-stats'));
        const chartSymbolLabels = @json(
            $chartSymbols->mapWithKeys(fn (string $symbol): array => [$symbol => market_display_code($symbol)])->all()
        );
        const homeLocale = @json(app()->getLocale() === 'en' ? 'en-US' : 'tr-TR');
        const initialSourceUpdatedRaw = @json(
            $latestFetchedAt?->timezone(config('app.display_timezone', 'Europe/Istanbul'))?->toIso8601String()
        );
        const liveStatusTexts = {
            waiting: @json(localized_text('Bekleniyor', 'Waiting')),
            checked: @json(localized_text('Kontrol edildi', 'Checked')),
            refreshed: @json(localized_text('Yeni veri alındı', 'New data received')),
            failed: @json(localized_text('Bağlantı hatası', 'Connection error')),
        };
        let marketChart;

        const chartElement = document.getElementById('marketChart');
        const chartSelector = document.getElementById('chartSymbolSelect');
        const heroCards = @json($heroCards);
        const heroChartCache = new Map();
        const sourceUpdatedNode = document.getElementById('homeSourceUpdatedAt');
        const liveRefreshStatusNode = document.getElementById('homeLiveRefreshStatus');

        async function fetchSeries(symbol, hours = 72) {
            const key = `${symbol}:${hours}`;
            if (heroChartCache.has(key)) {
                return heroChartCache.get(key);
            }

            const response = await fetch(`${chartBaseUrl}/${symbol}?hours=${hours}`, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) return [];
            const payload = await response.json();
            const points = payload.points || [];
            heroChartCache.set(key, points);
            return points;
        }

        async function renderHeroSparklines() {
            const themeColor = getComputedStyle(document.documentElement).getPropertyValue('--brand-accent').trim() || '#f59e0b';
            for (const card of heroCards) {
                const canvas = document.getElementById(`hero-chart-${card.key}`);
                if (!canvas) continue;
                const points = await fetchSeries(card.code, 48);
                const labels = points.map((point) => point.time);
                const values = points.map((point) => point.price);
                if (!values.length) continue;

                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{
                            data: values,
                            borderColor: themeColor,
                            backgroundColor: `${themeColor}22`,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 0,
                            borderWidth: 2,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false }, tooltip: { enabled: false } },
                        scales: { x: { display: false }, y: { display: false } },
                    },
                });
            }
        }

        async function refreshChart(symbol) {
            if (!chartElement || !symbol) {
                return;
            }

            const points = await fetchSeries(symbol, 120);
            const labels = points.map((point) => point.time);
            const values = points.map((point) => point.price);
            const themeColor = getComputedStyle(document.documentElement).getPropertyValue('--brand-primary').trim() || '#0f766e';

            if (marketChart) {
                marketChart.data.labels = labels;
                marketChart.data.datasets[0].data = values;
                marketChart.data.datasets[0].label = chartSymbolLabels[symbol] || symbol;
                marketChart.update();
                return;
            }

            marketChart = new Chart(chartElement, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: chartSymbolLabels[symbol] || symbol,
                            data: values,
                            borderColor: themeColor,
                            backgroundColor: `${themeColor}33`,
                            fill: true,
                            tension: 0.3,
                            pointRadius: 0,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: true },
                    },
                },
            });
        }

        function formatPrice(value) {
            const numeric = Number(value || 0);
            const digits = numeric >= 1000 ? 2 : (numeric >= 1 ? 4 : 6);

            return `${numeric.toLocaleString(homeLocale, {
                minimumFractionDigits: 2,
                maximumFractionDigits: digits,
            })} \u20BA`;
        }

        function formatChange(value) {
            const numeric = Number(value || 0);
            const sign = numeric > 0 ? '+' : '';

            return `${sign}${numeric.toLocaleString(homeLocale, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            })}%`;
        }

        function formatUpdateDate(rawDate) {
            if (!rawDate) return '-';

            const parsed = new Date(String(rawDate));
            if (Number.isNaN(parsed.getTime())) {
                return String(rawDate);
            }

            return parsed.toLocaleString(homeLocale, {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                timeZone: 'Europe/Istanbul',
            });
        }

        function applyTrendClass(element, change) {
            if (!element) return;

            element.classList.remove('trend-up', 'trend-down', 'trend-flat');
            if (change > 0) {
                element.classList.add('trend-up');
                return;
            }
            if (change < 0) {
                element.classList.add('trend-down');
                return;
            }
            element.classList.add('trend-flat');
        }

        let lastApiUpdatedRaw = initialSourceUpdatedRaw || null;

        async function refreshHomeLiveData() {
            const symbolSet = new Set();
            document.querySelectorAll('[data-home-price],[data-home-change]').forEach((element) => {
                if (element.dataset.homePrice) {
                    symbolSet.add(String(element.dataset.homePrice).toUpperCase());
                }
                if (element.dataset.homeChange) {
                    symbolSet.add(String(element.dataset.homeChange).toUpperCase());
                }
            });

            const symbols = Array.from(symbolSet);
            if (symbols.length === 0) return;

            try {
                const params = new URLSearchParams({ symbols: symbols.join(',') });
                const response = await fetch(`${liveStatsUrl}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const payload = await response.json();
                const highlights = payload.highlights || {};

                Object.entries(highlights).forEach(([code, item]) => {
                    const upperCode = String(code).toUpperCase();
                    const price = Number(item?.price ?? 0);
                    const change = Number(item?.change_rate ?? 0);

                    document.querySelectorAll(`[data-home-price="${upperCode}"]`).forEach((node) => {
                        node.textContent = formatPrice(price);
                    });

                    document.querySelectorAll(`[data-home-change="${upperCode}"]`).forEach((node) => {
                        node.textContent = formatChange(change);
                        applyTrendClass(node, change);
                    });
                });

                const apiUpdatedRaw = payload.updated_at_iso || payload.updated_at || null;
                if (apiUpdatedRaw && sourceUpdatedNode) {
                    sourceUpdatedNode.textContent = formatUpdateDate(apiUpdatedRaw);
                }

                const nowText = new Date().toLocaleTimeString(homeLocale, {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                });
                const hasNewData = Boolean(apiUpdatedRaw && apiUpdatedRaw !== lastApiUpdatedRaw);

                if (liveRefreshStatusNode) {
                    liveRefreshStatusNode.textContent = `${hasNewData ? liveStatusTexts.refreshed : liveStatusTexts.checked} · ${nowText}`;
                }

                if (apiUpdatedRaw) {
                    lastApiUpdatedRaw = apiUpdatedRaw;
                }
            } catch (error) {
                const nowText = new Date().toLocaleTimeString(homeLocale, {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                });

                if (liveRefreshStatusNode) {
                    liveRefreshStatusNode.textContent = `${liveStatusTexts.failed} · ${nowText}`;
                }
                console.error(error);
            }
        }

        renderHeroSparklines();
        if (liveRefreshStatusNode) {
            liveRefreshStatusNode.textContent = liveStatusTexts.waiting;
        }
        refreshHomeLiveData();
        setInterval(refreshHomeLiveData, 60000);

        if (chartSelector) {
            refreshChart(chartSelector.value);
            chartSelector.addEventListener('change', (event) => refreshChart(event.target.value));
        }
    </script>
@endpush


