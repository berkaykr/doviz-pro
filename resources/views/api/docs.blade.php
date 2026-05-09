@extends('layouts.public')

@section('content')
    @php
        $baseUrl = url('/');
        $statusLabel = $apiEnabled ? localized_text('Aktif', 'Active') : localized_text('Kapalı', 'Disabled');
        $docsLabel = $docsEnabled ? localized_text('Aktif', 'Active') : localized_text('Disabled', 'Disabled');
        $dailyLimitLabel = $defaultDailyLimit === -1 ? '∞' : number_format($defaultDailyLimit, 0, ',', '.');
    @endphp

    <section class="mb-8 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="bg-gradient-to-r from-slate-950 via-slate-800 to-cyan-700 p-6 text-white md:p-8">
            <p class="inline-flex rounded-full bg-white/15 px-3 py-1 text-[11px] font-bold uppercase tracking-[0.15em]">
                API Dokümantasyon
            </p>
            <h1 class="mt-3 text-3xl font-extrabold">
                {{ localized_text('Doviz Pro Geliştirici API', 'Doviz Pro Developer API') }}
            </h1>
            <p class="mt-3 max-w-3xl text-sm text-white/85 md:text-base">
                {{ localized_text('Döviz, altın ve kripto verilerini güvenli API anahtarları ile alabilirsiniz. Aşağıdaki örnekler ile dakikalar içinde entegrasyon yapabilirsiniz.', 'You can fetch FX, gold and crypto data using secure API keys. Use the examples below to integrate in minutes.') }}
            </p>

            <div class="mt-5 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-xl border border-white/20 bg-white/10 p-3">
                    <p class="text-xs font-bold uppercase text-white/70">{{ localized_text('API Durumu', 'API Status') }}</p>
                    <p class="mt-1 text-xl font-extrabold">{{ $statusLabel }}</p>
                </div>
                <div class="rounded-xl border border-white/20 bg-white/10 p-3">
                    <p class="text-xs font-bold uppercase text-white/70">{{ localized_text('Dokümantasyon', 'Documentation') }}</p>
                    <p class="mt-1 text-xl font-extrabold">{{ $docsLabel }}</p>
                </div>
                <div class="rounded-xl border border-white/20 bg-white/10 p-3">
                    <p class="text-xs font-bold uppercase text-white/70">{{ localized_text('Varsayılan Günlük Limit', 'Default Daily Limit') }}</p>
                    <p class="mt-1 text-xl font-extrabold">{{ $dailyLimitLabel }}</p>
                </div>
                <div class="rounded-xl border border-white/20 bg-white/10 p-3">
                    <p class="text-xs font-bold uppercase text-white/70">{{ localized_text('Dakikalık Limit', 'Per-minute Limit') }}</p>
                    <p class="mt-1 text-xl font-extrabold">{{ number_format($minuteLimit, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-8 grid gap-6 lg:grid-cols-2">
        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">{{ localized_text('Hızlı Başlangıç', 'Quick Start') }}</h2>
            <ol class="mt-4 space-y-2 text-sm text-slate-700">
                <li>1. {{ localized_text('Hesap oluşturun ve giriş yapın.', 'Create an account and sign in.') }}</li>
                <li>2. {{ localized_text('Profil sayfasından API anahtarı üretin.', 'Generate an API key from your profile page.') }}</li>
                <li>3. {{ localized_text('Her istekte X-API-KEY başlığı gönderin.', 'Send X-API-KEY header with each request.') }}</li>
                <li>4. {{ localized_text('JSON yanıtları uygulamanızda işleyin.', 'Parse JSON responses in your application.') }}</li>
            </ol>

            <div class="mt-4 rounded-xl bg-slate-950 p-4 font-mono text-xs text-slate-200">
<pre>GET {{ $baseUrl }}/api/v1/quotes
X-API-KEY: dvp_xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx</pre>
            </div>
        </article>

        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">{{ localized_text('Endpoint Özeti', 'Endpoint Summary') }}</h2>
            <div class="mt-4 space-y-2 responsive-mobile-only">
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-xs font-bold text-emerald-700">GET</p>
                    <p class="mt-1 font-mono text-xs text-slate-700">/api/v1/quotes</p>
                    <p class="mt-1 text-xs text-slate-600">{{ localized_text('Tüm son fiyatları döner.', 'Returns all latest prices.') }}</p>
                </article>
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-xs font-bold text-emerald-700">GET</p>
                    <p class="mt-1 font-mono text-xs text-slate-700">/api/v1/quotes/{code}</p>
                    <p class="mt-1 text-xs text-slate-600">{{ localized_text('Tek sembol detayını döner.', 'Returns one symbol details.') }}</p>
                </article>
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-xs font-bold text-emerald-700">GET</p>
                    <p class="mt-1 font-mono text-xs text-slate-700">/api/v1/chart/{code}?hours=72</p>
                    <p class="mt-1 text-xs text-slate-600">{{ localized_text('Grafik noktalarını döner (6-240 saat).', 'Returns chart points (6-240 hours).') }}</p>
                </article>
                <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-xs font-bold text-emerald-700">GET</p>
                    <p class="mt-1 font-mono text-xs text-slate-700">/api/v1/stats</p>
                    <p class="mt-1 text-xs text-slate-600">{{ localized_text('Piyasa özet istatistiklerini döner.', 'Returns market summary stats.') }}</p>
                </article>
            </div>
            <div class="mt-4 responsive-desktop-only overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                            <th class="px-3 py-2">Method</th>
                            <th class="px-3 py-2">Path</th>
                            <th class="px-3 py-2">{{ localized_text('Açıklama', 'Description') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2 font-semibold">GET</td>
                            <td class="px-3 py-2 font-mono text-xs">/api/v1/quotes</td>
                            <td class="px-3 py-2">{{ localized_text('Tüm son fiyatları döner.', 'Returns all latest prices.') }}</td>
                        </tr>
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2 font-semibold">GET</td>
                            <td class="px-3 py-2 font-mono text-xs">/api/v1/quotes/{code}</td>
                            <td class="px-3 py-2">{{ localized_text('Tek sembol detayını döner.', 'Returns one symbol details.') }}</td>
                        </tr>
                        <tr class="border-b border-slate-100">
                            <td class="px-3 py-2 font-semibold">GET</td>
                            <td class="px-3 py-2 font-mono text-xs">/api/v1/chart/{code}?hours=72</td>
                            <td class="px-3 py-2">{{ localized_text('Grafik noktalarını döner (6-240 saat).', 'Returns chart points (6-240 hours).') }}</td>
                        </tr>
                        <tr>
                            <td class="px-3 py-2 font-semibold">GET</td>
                            <td class="px-3 py-2 font-mono text-xs">/api/v1/stats</td>
                            <td class="px-3 py-2">{{ localized_text('Piyasa özet istatistiklerini döner.', 'Returns market summary stats.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <section class="mb-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">{{ localized_text('Örnek JSON Yanıtı', 'Sample JSON Response') }}</h2>
        <div class="mt-4 rounded-xl bg-slate-950 p-4 font-mono text-xs text-slate-200">
<pre>{
  "ok": true,
  "updated_at": "2026-02-18 00:55:01",
  "count": 4,
  "data": [
    {
      "code": "USD",
      "type": "Currency",
      "name": "Amerikan Doları",
      "price": 43.7281,
      "change_rate": -0.02,
      "fetched_at": "2026-02-18 00:55:01"
    }
  ]
}</pre>
        </div>
    </section>

    <section class="mb-8 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm" data-code-examples>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-bold text-slate-900">{{ localized_text('Kod Örnekleri', 'Code Examples') }}</h2>
            <div class="inline-flex rounded-xl border border-slate-200 bg-slate-50 p-1">
                <button type="button" data-example-tab="js" class="example-tab rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-700">JavaScript</button>
                <button type="button" data-example-tab="php" class="example-tab rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-700">PHP</button>
                <button type="button" data-example-tab="python" class="example-tab rounded-lg px-3 py-1.5 text-xs font-semibold text-slate-700">Python</button>
            </div>
        </div>

        <div class="mt-4 space-y-4">
            <div data-example-panel="js">
                <div class="rounded-xl bg-slate-950 p-4 font-mono text-xs text-slate-200">
<pre>const API_KEY = 'YOUR_API_KEY';
const BASE_URL = '{{ $baseUrl }}';

async function getQuotes() {
  const response = await fetch(`${BASE_URL}/api/v1/quotes?symbols=USD,EUR,GRA`, {
    headers: {
      'Accept': 'application/json',
      'X-API-KEY': API_KEY,
    },
  });

  if (!response.ok) {
    throw new Error(`HTTP ${response.status}`);
  }

  const data = await response.json();
  console.log(data);
}

getQuotes();</pre>
                </div>
            </div>

            <div data-example-panel="php" class="hidden">
                <div class="rounded-xl bg-slate-950 p-4 font-mono text-xs text-slate-200">
<pre>&lt;?php

$apiKey = 'YOUR_API_KEY';
$url = '{{ $baseUrl }}/api/v1/chart/USD?hours=72';

$context = stream_context_create([
    'http' =&gt; [
        'method' =&gt; 'GET',
        'header' =&gt; "Accept: application/json\r\nX-API-KEY: {$apiKey}\r\n",
        'timeout' =&gt; 15,
    ],
]);

$result = file_get_contents($url, false, $context);
$data = json_decode($result, true);

print_r($data);</pre>
                </div>
            </div>

            <div data-example-panel="python" class="hidden">
                <div class="rounded-xl bg-slate-950 p-4 font-mono text-xs text-slate-200">
<pre>import requests

API_KEY = "YOUR_API_KEY"
BASE_URL = "{{ $baseUrl }}"

response = requests.get(
    f"{BASE_URL}/api/v1/stats",
    headers={
        "Accept": "application/json",
        "X-API-KEY": API_KEY,
    },
    timeout=15,
)

response.raise_for_status()
print(response.json())</pre>
                </div>
            </div>
        </div>
    </section>

    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900">{{ localized_text('Limit Başlıkları', 'Rate Limit Headers') }}</h2>
        <div class="mt-3 space-y-2 responsive-mobile-only">
            <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                <p class="font-mono text-xs text-slate-700">X-API-Daily-Limit</p>
                <p class="mt-1 text-xs text-slate-600">{{ localized_text('Günlük limit. Sonsuz durumda ∞ döner.', 'Daily limit. Returns ∞ for unlimited.') }}</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                <p class="font-mono text-xs text-slate-700">X-API-Daily-Used</p>
                <p class="mt-1 text-xs text-slate-600">{{ localized_text('Bugün kullanılan toplam istek adedi.', 'Total requests used today.') }}</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                <p class="font-mono text-xs text-slate-700">X-API-Daily-Remaining</p>
                <p class="mt-1 text-xs text-slate-600">{{ localized_text('Günlük kalan kullanım hakkı.', 'Remaining daily quota.') }}</p>
            </article>
            <article class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                <p class="font-mono text-xs text-slate-700">X-API-Minute-Limit</p>
                <p class="mt-1 text-xs text-slate-600">{{ localized_text('Dakikalık maksimum istek limiti.', 'Maximum requests allowed per minute.') }}</p>
            </article>
        </div>
        <div class="mt-3 responsive-desktop-only overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-3 py-2">Header</th>
                        <th class="px-3 py-2">{{ localized_text('Açıklama', 'Description') }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-2 font-mono text-xs">X-API-Daily-Limit</td>
                        <td class="px-3 py-2">{{ localized_text('Günlük limit. Sonsuz durumda ∞ döner.', 'Daily limit. Returns ∞ for unlimited.') }}</td>
                    </tr>
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-2 font-mono text-xs">X-API-Daily-Used</td>
                        <td class="px-3 py-2">{{ localized_text('Bugün kullanılan toplam istek adedi.', 'Total requests used today.') }}</td>
                    </tr>
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-2 font-mono text-xs">X-API-Daily-Remaining</td>
                        <td class="px-3 py-2">{{ localized_text('Günlük kalan kullanım hakkı.', 'Remaining daily quota.') }}</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-mono text-xs">X-API-Minute-Limit</td>
                        <td class="px-3 py-2">{{ localized_text('Dakikalık maksimum istek limiti.', 'Maximum requests allowed per minute.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const container = document.querySelector('[data-code-examples]');
            if (!container) return;

            const tabs = Array.from(container.querySelectorAll('[data-example-tab]'));
            const panels = Array.from(container.querySelectorAll('[data-example-panel]'));

            const activate = (key) => {
                tabs.forEach((tab) => {
                    const active = tab.dataset.exampleTab === key;
                    tab.classList.toggle('bg-slate-900', active);
                    tab.classList.toggle('text-white', active);
                });

                panels.forEach((panel) => {
                    panel.classList.toggle('hidden', panel.dataset.examplePanel !== key);
                });
            };

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => activate(tab.dataset.exampleTab));
            });

            activate('js');
        })();
    </script>
@endpush

