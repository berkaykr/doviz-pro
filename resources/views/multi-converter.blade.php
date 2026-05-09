@extends('layouts.public')

@section('content')
    @php
        $preferredOrder = collect(['USD', 'EUR', 'GBP', 'TRY', 'CHF', 'JPY', 'SAR', 'AED', 'CAD', 'AUD']);
        $currencyRateCollection = collect($currencyRates)
            ->sortBy(function (array $rate) use ($preferredOrder): string {
                $code = strtoupper((string) ($rate['code'] ?? ''));
                $index = $preferredOrder->search($code);
                $priority = $index === false ? 999 : (int) $index;

                return str_pad((string) $priority, 3, '0', STR_PAD_LEFT).'_'.$code;
            })
            ->values();
        $defaultSourceCode = $currencyRateCollection->firstWhere('code', 'TRY')['code'] ?? ($currencyRateCollection->first()['code'] ?? 'TRY');
        $defaultSourceRate = (float) ($currencyRateCollection->firstWhere('code', $defaultSourceCode)['price'] ?? 1);
        $defaultSourceAmount = 100;
        $defaultTryValue = $defaultSourceAmount * $defaultSourceRate;
        $lastUpdate = $latestFetchedAt?->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i') ?? '-';
    @endphp

    <section class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-cyan-700">
                    {{ localized_text('Canlı FX', 'Live FX') }}
                </p>
                <h1 class="mt-1 text-xl font-black text-slate-900 md:text-2xl">
                    {{ localized_text('Çoklu Çeviri', 'Multi Converter') }}
                </h1>
            </div>
            <div class="flex flex-wrap gap-2 text-[11px] font-semibold">
                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-slate-700">
                    {{ __('site.last_update') }}: {{ $lastUpdate }}
                </span>
                <span class="rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-slate-700">
                    {{ __('site.currencies') }}: {{ $currencyRateCollection->count() }}
                </span>
            </div>
        </div>

        <p class="mt-2 text-xs text-slate-600">
            {{ localized_text('Herhangi bir satırdaki miktarı değiştir, tüm dövizler aynı anda güncellensin.', 'Edit any row amount to update all currencies instantly.') }}
        </p>
    </section>

    @if (ad_slot('multi_converter_top') !== '')
        <section class="mb-4">
            <div class="justify-items-center">{!! ad_slot('multi_converter_top') !!}</div>
        </section>
    @endif

    <section class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm md:p-4">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <p class="text-xs font-bold text-slate-700" id="multiConverterSummary"></p>
            <p class="text-[11px] font-semibold text-slate-500">
                {{ localized_text('Aktif satır vurgulanır', 'Active row is highlighted') }}
            </p>
        </div>

        <div class="rounded-xl border border-slate-200">
            <div class="max-h-[72vh] space-y-2 overflow-y-auto p-2 responsive-mobile-only">
                @foreach ($currencyRateCollection as $rate)
                    @php
                        $price = (float) ($rate['price'] ?? 0);
                        $seedValue = $price > 0 ? ($defaultTryValue / $price) : 0;
                        $seedValueText = rtrim(rtrim(number_format($seedValue, 6, '.', ''), '0'), '.');
                        $seedValueText = $seedValueText === '' ? '0' : $seedValueText;
                    @endphp
                    <article
                        data-multi-row
                        data-code="{{ $rate['code'] }}"
                        class="rounded-lg border border-slate-200 bg-white px-2.5 py-2.5 transition-colors"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0 flex-1">
                                <span class="inline-flex rounded-md bg-slate-900 px-1.5 py-0.5 text-[10px] font-bold text-white">
                                    {{ market_display_code($rate['code']) }}
                                </span>
                                <p class="mt-1 break-words text-[12px] font-semibold leading-tight text-slate-800">
                                    {{ $rate['name'] }}
                                </p>
                            </div>
                            <input
                                type="text"
                                inputmode="decimal"
                                value="{{ $seedValueText }}"
                                data-multi-input
                                data-code="{{ $rate['code'] }}"
                                class="h-9 w-28 shrink-0 rounded-md border border-slate-300 bg-white px-2 text-right text-[12px] font-bold text-slate-900 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200"
                            >
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-2 text-[11px]">
                            <span class="font-semibold text-slate-500">{{ localized_text('1 Birim', '1 Unit') }}</span>
                            <span class="font-bold text-slate-700">{{ format_market_value($price, $rate['code'], 'Currency') }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="responsive-desktop-only max-h-[72vh] overflow-auto">
                <table class="w-full min-w-[860px] table-fixed text-sm">
                    <thead class="sticky top-0 z-10 bg-slate-100 text-slate-600">
                        <tr>
                            <th class="w-24 px-2 py-2 text-left font-bold uppercase tracking-wide">{{ __('site.code') }}</th>
                            <th class="px-2 py-2 text-left font-bold uppercase tracking-wide">{{ __('site.name') }}</th>
                            <th class="w-44 px-2 py-2 text-left font-bold uppercase tracking-wide">{{ localized_text('1 Birim', '1 Unit') }}</th>
                            <th class="w-52 px-2 py-2 text-right font-bold uppercase tracking-wide">{{ __('site.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($currencyRateCollection as $rate)
                            @php
                                $price = (float) ($rate['price'] ?? 0);
                                $seedValue = $price > 0 ? ($defaultTryValue / $price) : 0;
                                $seedValueText = rtrim(rtrim(number_format($seedValue, 6, '.', ''), '0'), '.');
                                $seedValueText = $seedValueText === '' ? '0' : $seedValueText;
                            @endphp
                            <tr data-multi-row data-code="{{ $rate['code'] }}" class="border-b border-slate-100 transition-colors hover:bg-slate-50">
                                <td class="px-2 py-2.5">
                                    <span class="inline-flex rounded-md bg-slate-900 px-2 py-1 text-[11px] font-bold text-white">{{ market_display_code($rate['code']) }}</span>
                                </td>
                                <td class="px-2 py-2.5 font-semibold text-slate-800">{{ $rate['name'] }}</td>
                                <td class="px-2 py-2.5 whitespace-nowrap font-semibold text-slate-700">
                                    {{ format_market_value($price, $rate['code'], 'Currency') }}
                                </td>
                                <td class="px-2 py-2.5">
                                    <input
                                        type="text"
                                        inputmode="decimal"
                                        value="{{ $seedValueText }}"
                                        data-multi-input
                                        data-code="{{ $rate['code'] }}"
                                        class="h-8 w-full rounded-lg border border-slate-300 bg-white px-2 text-right text-sm font-bold text-slate-900 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200"
                                    >
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        const multiRates = @json($currencyRateCollection->all());
        const localeForFormat = @json(app()->getLocale() === 'en' ? 'en-US' : 'tr-TR');
        const defaultSourceCode = @json($defaultSourceCode);
        const defaultSourceAmount = @json($defaultSourceAmount);

        function sanitizeDecimal(input) {
            if (typeof input !== 'string') return Number(input || 0);
            const normalized = input.replace(/\s+/g, '').replace(',', '.');
            const parsed = Number(normalized);

            return Number.isFinite(parsed) ? parsed : 0;
        }

        function precisionFor(value) {
            const abs = Math.abs(Number(value || 0));
            if (abs >= 1000) return 2;
            if (abs >= 1) return 4;
            return 6;
        }

        function valueForInput(value) {
            const digits = precisionFor(value);
            const fixed = Number(value || 0).toFixed(digits);
            const trimmed = fixed.replace(/\.?0+$/, '');
            return trimmed === '' ? '0' : trimmed;
        }

        function valueForSummary(value) {
            const digits = precisionFor(value);
            return Number(value || 0).toLocaleString(localeForFormat, {
                minimumFractionDigits: 2,
                maximumFractionDigits: digits,
            });
        }

        function initMultiConverter() {
            const inputs = Array.from(document.querySelectorAll('[data-multi-input]'));
            const rows = Array.from(document.querySelectorAll('[data-multi-row]'));
            const summary = document.getElementById('multiConverterSummary');
            if (!inputs.length || !summary) return;

            const rateMap = new Map();
            multiRates.forEach((rate) => {
                const code = String(rate.code || '').toUpperCase();
                const price = Number(rate.price || 0);
                if (code !== '') {
                    rateMap.set(code, price);
                }
            });

            let syncing = false;

            const activateRow = (activeCode) => {
                rows.forEach((row) => {
                    const rowCode = String(row.dataset.code || '').toUpperCase();
                    const isActive = rowCode === activeCode;

                    row.classList.toggle('bg-cyan-50', isActive);
                    row.classList.toggle('border-cyan-300', isActive);
                });
            };

            const syncAll = (sourceCode, sourceAmount) => {
                const normalizedCode = String(sourceCode || '').toUpperCase();
                const sourceRate = Number(rateMap.get(normalizedCode) || 0);
                if (!sourceRate || sourceAmount < 0) return;

                const tryValue = sourceAmount * sourceRate;
                syncing = true;
                inputs.forEach((input) => {
                    const code = String(input.dataset.code || '').toUpperCase();
                    const targetRate = Number(rateMap.get(code) || 0);
                    if (!targetRate) return;
                    input.value = valueForInput(tryValue / targetRate);
                });
                syncing = false;

                summary.textContent = `${valueForSummary(sourceAmount)} ${normalizedCode} = ${valueForSummary(tryValue)} TRY`;
                activateRow(normalizedCode);
            };

            inputs.forEach((input) => {
                input.addEventListener('input', () => {
                    if (syncing) return;
                    const code = String(input.dataset.code || '').toUpperCase();
                    const amount = sanitizeDecimal(input.value);
                    syncAll(code, amount);
                });
            });

            syncAll(defaultSourceCode, Number(defaultSourceAmount || 100));
        }

        initMultiConverter();
    </script>
@endpush


