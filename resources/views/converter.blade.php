@extends('layouts.public')

@section('content')
    @php
        $currencyRateCollection = collect($currencyRates)->values();
        $goldRateCollection = collect($goldRates)->values();

        $subtitle = localized_text(
            'Döviz ve altın fiyatlarını canlı verilerle saniyeler içinde çevirin. Profesyonel, hızlı ve mobil uyumlu deneyim.',
            'Convert FX and gold prices in seconds with live market data. Professional, fast, and mobile-friendly experience.',
        );

        $lastUpdate = $latestFetchedAt?->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i') ?? '-';

        $currencyFromDefault = $currencyRateCollection->firstWhere('code', 'USD')['code'] ?? ($currencyRateCollection->first()['code'] ?? 'TRY');
        $currencyToDefault = $currencyRateCollection->firstWhere('code', 'TRY')['code'] ?? ($currencyRateCollection->skip(1)->first()['code'] ?? $currencyFromDefault);

        $goldFromDefault = $goldRateCollection->first()['code'] ?? '';
        $goldToDefault = $goldRateCollection->skip(1)->first()['code'] ?? $goldFromDefault;

        $marketHighlights = collect(['USD', 'EUR', 'GBP', 'CHF', 'JPY', 'SAR'])
            ->map(fn (string $code) => $currencyRateCollection->firstWhere('code', $code))
            ->filter()
            ->take(6)
            ->values();

        if ($marketHighlights->count() < 6) {
            $extra = $currencyRateCollection
                ->whereNotIn('code', $marketHighlights->pluck('code')->push('TRY')->all())
                ->take(6 - $marketHighlights->count());

            $marketHighlights = $marketHighlights->concat($extra)->values();
        }
    @endphp

    <section class="relative mb-8 overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-2xl">
        <div class="pointer-events-none absolute -left-20 -top-20 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 top-16 h-72 w-72 rounded-full bg-amber-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-slate-900/20 to-transparent"></div>

        <div class="relative grid gap-6 bg-gradient-to-br from-slate-950 via-slate-800 to-teal-700 p-6 text-white md:p-8 xl:grid-cols-[1.2fr_1fr]">
            <div>
                <p class="inline-flex rounded-full bg-white/15 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.14em]">
                    {{ __('site.converter') }}
                </p>

                <h1 class="mt-4 max-w-2xl text-2xl font-extrabold leading-tight md:text-4xl">
                    {{ localized_text('Modern Finansal Hızlı Çeviri', 'Modern Financial Quick Converter') }}
                </h1>

                <p class="mt-3 max-w-2xl text-sm text-white/85 md:text-base">
                    {{ $subtitle }}
                </p>

                <div class="mt-5 flex flex-wrap gap-2 text-xs font-semibold md:text-sm">
                    <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5">{{ __('site.last_update') }}: {{ $lastUpdate }}</span>
                    <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5">{{ __('site.currencies') }}: {{ $currencyRateCollection->count() }}</span>
                    <span class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5">{{ __('site.golds') }}: {{ $goldRateCollection->count() }}</span>
                </div>

                <div class="mt-6 grid max-w-xl gap-2 sm:grid-cols-3">
                    <button type="button" data-currency-pair data-from="USD" data-to="TRY" data-amount="100" class="pair-chip rounded-xl border border-white/25 bg-white/10 px-3 py-2 text-left text-xs font-semibold transition hover:bg-white/20">
                        <span class="block text-[10px] uppercase text-white/70">Hızlı</span>
                        <span class="block">USD / TRY</span>
                    </button>
                    <button type="button" data-currency-pair data-from="EUR" data-to="TRY" data-amount="100" class="pair-chip rounded-xl border border-white/25 bg-white/10 px-3 py-2 text-left text-xs font-semibold transition hover:bg-white/20">
                        <span class="block text-[10px] uppercase text-white/70">Hızlı</span>
                        <span class="block">EUR / TRY</span>
                    </button>
                    <button type="button" data-currency-pair data-from="GBP" data-to="TRY" data-amount="100" class="pair-chip rounded-xl border border-white/25 bg-white/10 px-3 py-2 text-left text-xs font-semibold transition hover:bg-white/20">
                        <span class="block text-[10px] uppercase text-white/70">Hızlı</span>
                        <span class="block">GBP / TRY</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                @foreach ($marketHighlights as $rate)
                    <article class="rounded-2xl border border-white/25 bg-white/10 p-3 backdrop-blur-md">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-white/70">{{ market_display_code($rate['code']) }}</p>
                        <p class="mt-1 text-base font-extrabold leading-tight md:text-lg">{{ format_market_value($rate['price'], $rate['code'], 'Currency') }}</p>
                        <p class="mt-1 line-clamp-1 text-[11px] text-white/70">{{ $rate['name'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if (ad_slot('converter_top') !== '')
        <section class="mb-8">
            <div class="justify-items-center">{!! ad_slot('converter_top') !!}</div>
        </section>
    @endif

    <section class="grid gap-6 2xl:grid-cols-2">
        <article class="relative overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="pointer-events-none absolute -right-20 -top-20 h-48 w-48 rounded-full bg-cyan-500/10 blur-3xl"></div>

            <header class="relative mb-5 flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-cyan-700">{{ __('site.currencies') }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900">{{ __('site.converter') }}</h2>
                </div>
                <span id="currencyToBadge" class="rounded-full border border-cyan-200 bg-cyan-50 px-3 py-1 text-xs font-bold text-cyan-700">{{ $currencyToDefault ?: 'TRY' }}</span>
            </header>

            <div class="relative space-y-4">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <label for="currencyAmount" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('site.amount') }}</label>
                    <div class="flex items-end justify-between gap-2">
                        <input id="currencyAmount" type="number" min="0" step="0.01" value="100" class="w-full border-0 bg-transparent px-0 text-3xl font-black text-slate-900 focus:ring-0 md:text-4xl">
                        <span id="currencyFromBadge" class="pb-2 text-sm font-bold text-slate-500">{{ $currencyFromDefault ?: 'TRY' }}</span>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-2" data-quick-buttons data-input="currencyAmount">
                        <button type="button" data-value="100" class="quick-button rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-900 hover:text-slate-900">100</button>
                        <button type="button" data-value="1000" class="quick-button rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-900 hover:text-slate-900">1.000</button>
                        <button type="button" data-value="10000" class="quick-button rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-900 hover:text-slate-900">10.000</button>
                        <button type="button" data-value="100000" class="quick-button rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-900 hover:text-slate-900">100.000</button>
                    </div>
                </div>

                <div class="grid items-end gap-3 sm:grid-cols-[1fr_auto_1fr]">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                        <label for="currencyFrom" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('site.from') }}</label>
                        <select id="currencyFrom" class="w-full rounded-xl border-slate-300 bg-white text-sm font-semibold">
                            @foreach ($currencyRateCollection as $rate)
                                <option value="{{ $rate['code'] }}" @selected($rate['code'] === $currencyFromDefault)>
                                    {{ market_display_label($rate['code'], $rate['name']) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button
                        id="currencySwap"
                        type="button"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-300 bg-white text-slate-700 transition hover:-rotate-12 hover:border-slate-900 hover:text-slate-900"
                        aria-label="{{ localized_text('Döviz yönünü değiştir', 'Swap currency direction') }}"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4" />
                        </svg>
                    </button>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                        <label for="currencyTo" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('site.to') }}</label>
                        <select id="currencyTo" class="w-full rounded-xl border-slate-300 bg-white text-sm font-semibold">
                            @foreach ($currencyRateCollection as $rate)
                                <option value="{{ $rate['code'] }}" @selected($rate['code'] === $currencyToDefault)>
                                    {{ market_display_label($rate['code'], $rate['name']) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="currencyHint" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600"></div>
            </div>

            <div class="relative mt-5 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-cyan-700 p-5 text-white">
                <p class="text-[11px] uppercase tracking-[0.15em] text-white/70">{{ __('site.result') }}</p>
                <p id="currencyResult" class="mt-2 text-3xl font-black md:text-4xl">0,00 &#8378;</p>
                <p class="mt-2 text-xs text-white/70">
                    {{ localized_text('Dönüşüm sonucu güncel piyasa fiyatına göre anlık hesaplanır.', 'The conversion result is calculated instantly based on current market prices.') }}
                </p>
            </div>
        </article>

        <article class="relative overflow-hidden rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-sm">
            <div class="pointer-events-none absolute -left-20 -top-20 h-48 w-48 rounded-full bg-amber-500/10 blur-3xl"></div>

            <header class="relative mb-5 flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-amber-700">{{ __('site.golds') }}</p>
                    <h2 class="mt-1 text-2xl font-extrabold text-slate-900">{{ __('site.converter') }}</h2>
                </div>
                <span id="goldToBadge" class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-bold text-amber-700">{{ $goldToDefault ?: 'TRY' }}</span>
            </header>

            @if ($goldRateCollection->isEmpty())
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-700">
                    {{ localized_text('Altın verisi henüz bulunamadı. İlk veri çekiminden sonra bu bölüm otomatik olarak aktif olur.', 'Gold data is not available yet. This section becomes active automatically after the first data fetch.') }}
                </div>
            @else
                <div class="relative space-y-4">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <label for="goldAmount" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('site.amount') }}</label>
                        <div class="flex items-end justify-between gap-2">
                            <input id="goldAmount" type="number" min="0" step="0.01" value="1" class="w-full border-0 bg-transparent px-0 text-3xl font-black text-slate-900 focus:ring-0 md:text-4xl">
                            <span id="goldFromBadge" class="pb-2 text-sm font-bold text-slate-500">{{ $goldFromDefault ?: 'TRY' }}</span>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2" data-quick-buttons data-input="goldAmount">
                            <button type="button" data-value="1" class="quick-button rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-900 hover:text-slate-900">1</button>
                            <button type="button" data-value="5" class="quick-button rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-900 hover:text-slate-900">5</button>
                            <button type="button" data-value="10" class="quick-button rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-900 hover:text-slate-900">10</button>
                            <button type="button" data-value="25" class="quick-button rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-slate-900 hover:text-slate-900">25</button>
                        </div>
                    </div>

                    <div class="grid items-end gap-3 sm:grid-cols-[1fr_auto_1fr]">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                            <label for="goldFrom" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('site.from') }}</label>
                            <select id="goldFrom" class="w-full rounded-xl border-slate-300 bg-white text-sm font-semibold">
                                @foreach ($goldRateCollection as $rate)
                                    <option value="{{ $rate['code'] }}" @selected($rate['code'] === $goldFromDefault)>
                                        {{ market_display_label($rate['code'], $rate['name']) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button
                            id="goldSwap"
                            type="button"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-300 bg-white text-slate-700 transition hover:-rotate-12 hover:border-slate-900 hover:text-slate-900"
                            aria-label="{{ localized_text('Altın yönünü değiştir', 'Swap gold direction') }}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4" />
                            </svg>
                        </button>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
                            <label for="goldTo" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('site.to') }}</label>
                            <select id="goldTo" class="w-full rounded-xl border-slate-300 bg-white text-sm font-semibold">
                                @foreach ($goldRateCollection as $rate)
                                    <option value="{{ $rate['code'] }}" @selected($rate['code'] === $goldToDefault)>
                                        {{ market_display_label($rate['code'], $rate['name']) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div id="goldHint" class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600"></div>
                </div>

                <div class="relative mt-5 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-amber-600 p-5 text-white">
                    <p class="text-[11px] uppercase tracking-[0.15em] text-white/70">{{ __('site.result') }}</p>
                    <p id="goldResult" class="mt-2 text-3xl font-black md:text-4xl">0,00 &#8378;</p>
                    <p class="mt-2 text-xs text-white/70">
                        {{ localized_text('Gram, çeyrek, yarım ve diğer altın türleri arasında anlık dönüşüm yapın.', 'Perform instant conversion between gram, quarter, half, and other gold types.') }}
                    </p>
                </div>
            @endif
        </article>
    </section>
@endsection

@push('scripts')
    <script>
        const currencyRates = @json($currencyRateCollection->all());
        const goldRates = @json($goldRateCollection->all());
        const currentLocale = @json(app()->getLocale() === 'en' ? 'en-US' : 'tr-TR');
        const trySymbol = '\u20BA';
        const liveRateLabel = @json(localized_text('Canlı Kur', 'Live Rate'));
        const currencySymbolMap = {
            TRY: '\u20BA',
            USD: '$',
            EUR: '\u20AC',
            GBP: '\u00A3',
            CHF: 'CHF',
            JPY: '\u00A5',
            RUB: '\u20BD',
            SAR: '\uFDFC',
            AED: 'AED',
            AUD: 'A$',
            CAD: 'C$',
            NZD: 'NZ$',
            SEK: 'kr',
            NOK: 'kr',
            DKK: 'kr',
            PLN: 'z\u0142',
            HUF: 'Ft',
            CZK: 'K\u010D',
            RON: 'lei',
            CNY: '\u00A5',
            INR: '\u20B9',
            MXN: '$',
            ZAR: 'R',
            BHD: 'BHD',
            KWD: 'KWD',
            QAR: 'QAR',
        };

        function getPrecision(value, max = 6) {
            if (value >= 1000) return 2;
            if (value >= 1) return 4;
            return Math.min(max, 6);
        }

        function formatNumber(value, digits = 4) {
            return Number(value || 0).toLocaleString(currentLocale, {
                minimumFractionDigits: 2,
                maximumFractionDigits: digits,
            });
        }

        function findRate(rates, code) {
            return rates.find((rate) => rate.code === code) || null;
        }

        function resolveResultSymbol(code, useTargetSymbol = false) {
            if (!useTargetSymbol) {
                return trySymbol;
            }

            const targetCode = String(code || '').toUpperCase();
            if (targetCode === '' || targetCode === 'TRY') {
                return trySymbol;
            }

            return currencySymbolMap[targetCode] || targetCode;
        }

        function animateResult(node) {
            if (!node || typeof node.animate !== 'function') return;
            node.animate([
                { transform: 'scale(1)', opacity: 0.9 },
                { transform: 'scale(1.03)', opacity: 1 },
                { transform: 'scale(1)', opacity: 1 },
            ], {
                duration: 260,
                easing: 'ease-out',
            });
        }

        function calculate(rates, amountInputId, fromInputId, toInputId, resultId, hintId, useTargetSymbol = false) {
            const amountNode = document.getElementById(amountInputId);
            const fromSelect = document.getElementById(fromInputId);
            const toSelect = document.getElementById(toInputId);
            const resultNode = document.getElementById(resultId);
            const hintNode = document.getElementById(hintId);

            if (!amountNode || !fromSelect || !toSelect || !resultNode || !hintNode) {
                return;
            }

            const amount = Number(amountNode.value || 0);
            const from = findRate(rates, fromSelect.value);
            const to = findRate(rates, toSelect.value);

            if (!from || !to || !Number(from.price) || !Number(to.price) || amount < 0) {
                resultNode.textContent = `- ${trySymbol}`;
                hintNode.textContent = '-';
                return;
            }

            const result = (amount * Number(from.price)) / Number(to.price);
            const ratio = Number(from.price) / Number(to.price);
            const resultSymbol = resolveResultSymbol(to.code || toSelect.value, useTargetSymbol);
            const resultText = `${formatNumber(result, getPrecision(result))} ${resultSymbol}`;
            const hintText = `${liveRateLabel}: 1 ${from.code} = ${formatNumber(ratio, 6)} ${to.code}`;

            if (resultNode.textContent !== resultText) {
                resultNode.textContent = resultText;
                animateResult(resultNode);
            }

            hintNode.textContent = hintText;
        }

        function bindCalculator(rates, amountInputId, fromInputId, toInputId, resultId, hintId, useTargetSymbol = false) {
            [amountInputId, fromInputId, toInputId].forEach((id) => {
                const node = document.getElementById(id);
                if (!node) return;
                node.addEventListener('input', () => calculate(rates, amountInputId, fromInputId, toInputId, resultId, hintId, useTargetSymbol));
                node.addEventListener('change', () => calculate(rates, amountInputId, fromInputId, toInputId, resultId, hintId, useTargetSymbol));
            });

            calculate(rates, amountInputId, fromInputId, toInputId, resultId, hintId, useTargetSymbol);
        }

        function bindSwap(fromId, toId, swapId, callback) {
            const from = document.getElementById(fromId);
            const to = document.getElementById(toId);
            const swap = document.getElementById(swapId);
            if (!from || !to || !swap) return;

            swap.addEventListener('click', () => {
                const current = from.value;
                from.value = to.value;
                to.value = current;
                callback();
            });
        }

        function bindUnitBadges(fromSelectId, toSelectId, fromBadgeId, toBadgeId, fallback = 'TRY') {
            const fromSelect = document.getElementById(fromSelectId);
            const toSelect = document.getElementById(toSelectId);
            const fromBadge = document.getElementById(fromBadgeId);
            const toBadge = document.getElementById(toBadgeId);

            if (!fromSelect || !toSelect || !fromBadge || !toBadge) return;

            const update = () => {
                fromBadge.textContent = String(fromSelect.value || fallback).toUpperCase();
                toBadge.textContent = String(toSelect.value || fallback).toUpperCase();
            };

            fromSelect.addEventListener('change', update);
            fromSelect.addEventListener('input', update);
            toSelect.addEventListener('change', update);
            toSelect.addEventListener('input', update);
            update();
        }

        function setQuickButtonState(group, inputValue) {
            group.querySelectorAll('button[data-value]').forEach((button) => {
                const isActive = Number(button.dataset.value) === Number(inputValue);
                button.classList.toggle('bg-amber-300', isActive);
                button.classList.toggle('text-slate-900', isActive);
                button.classList.toggle('border-amber-400', isActive);
            });
        }

        function bindQuickButtons() {
            document.querySelectorAll('[data-quick-buttons]').forEach((group) => {
                const inputId = group.dataset.input;
                const input = document.getElementById(inputId);
                if (!input) return;

                setQuickButtonState(group, input.value);

                group.querySelectorAll('button[data-value]').forEach((button) => {
                    button.addEventListener('click', () => {
                        input.value = button.dataset.value || '0';
                        setQuickButtonState(group, input.value);
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                    });
                });

                input.addEventListener('input', () => setQuickButtonState(group, input.value));
            });
        }

        function bindPairButtons() {
            const buttons = Array.from(document.querySelectorAll('[data-currency-pair]'));
            const from = document.getElementById('currencyFrom');
            const to = document.getElementById('currencyTo');
            const amount = document.getElementById('currencyAmount');
            if (!buttons.length || !from || !to || !amount) return;

            const activate = (active) => {
                buttons.forEach((button) => {
                    const isActive = button === active;
                    button.classList.toggle('ring-2', isActive);
                    button.classList.toggle('ring-white/70', isActive);
                    button.classList.toggle('bg-white/20', isActive);
                });
            };

            buttons.forEach((button) => {
                button.addEventListener('click', () => {
                    const fromCode = button.dataset.from;
                    const toCode = button.dataset.to;
                    const amountValue = button.dataset.amount || amount.value;

                    if (fromCode && Array.from(from.options).some((option) => option.value === fromCode)) {
                        from.value = fromCode;
                    }

                    if (toCode && Array.from(to.options).some((option) => option.value === toCode)) {
                        to.value = toCode;
                    }

                    amount.value = amountValue;
                    activate(button);

                    amount.dispatchEvent(new Event('input', { bubbles: true }));
                    from.dispatchEvent(new Event('change', { bubbles: true }));
                    to.dispatchEvent(new Event('change', { bubbles: true }));
                });
            });
        }

        const updateCurrency = () => calculate(currencyRates, 'currencyAmount', 'currencyFrom', 'currencyTo', 'currencyResult', 'currencyHint', true);
        const updateGold = () => calculate(goldRates, 'goldAmount', 'goldFrom', 'goldTo', 'goldResult', 'goldHint', false);

        bindCalculator(currencyRates, 'currencyAmount', 'currencyFrom', 'currencyTo', 'currencyResult', 'currencyHint', true);
        bindUnitBadges('currencyFrom', 'currencyTo', 'currencyFromBadge', 'currencyToBadge', 'TRY');
        bindSwap('currencyFrom', 'currencyTo', 'currencySwap', updateCurrency);
        bindPairButtons();

        if (goldRates.length > 0) {
            bindCalculator(goldRates, 'goldAmount', 'goldFrom', 'goldTo', 'goldResult', 'goldHint', false);
            bindUnitBadges('goldFrom', 'goldTo', 'goldFromBadge', 'goldToBadge', 'TRY');
            bindSwap('goldFrom', 'goldTo', 'goldSwap', updateGold);
        }

        bindQuickButtons();
    </script>
@endpush

