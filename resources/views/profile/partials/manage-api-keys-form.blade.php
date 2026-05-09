<section>
    <header>
        <h2 class="text-lg font-extrabold text-slate-900">
            {{ localized_text('API Anahtarlarý', 'API Keys') }}
        </h2>

        <p class="mt-1 text-sm text-slate-600">
            {{ localized_text('API anahtarýnýzý üretin ve kullaným limitinizi buradan takip edin.', 'Generate your API key and track your usage limits here.') }}
        </p>
    </header>

    <div class="mt-4 grid gap-3 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <p class="text-xs font-semibold uppercase text-slate-500">{{ localized_text('API Eriþimi', 'API Access') }}</p>
            <p class="mt-1 text-lg font-bold text-slate-900">{{ $apiAccessEnabled ? localized_text('Açýk', 'Enabled') : localized_text('Kapalý', 'Disabled') }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <p class="text-xs font-semibold uppercase text-slate-500">{{ localized_text('Günlük Limit', 'Daily Limit') }}</p>
            <p class="mt-1 text-lg font-bold text-slate-900">
                {{ $apiDailyLimit === -1 ? localized_text('Sýnýrsýz', 'Unlimited') : number_format($apiDailyLimit, 0, ',', '.') }}
            </p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2">
            <p class="text-xs font-semibold uppercase text-slate-500">{{ localized_text('Bugünkü Kullaným', 'Today Usage') }}</p>
            <p class="mt-1 text-lg font-bold text-slate-900">{{ number_format($apiTodayUsage, 0, ',', '.') }}</p>
        </div>
    </div>

    @if (session('new_api_key'))
        <div class="mt-4 rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm text-emerald-800">
            <p class="font-bold">
                {{ localized_text('Yeni API anahtarýnýz oluþturuldu. Bu deðer sadece bir kez gösterilir:', 'Your new API key was created. This value is shown only once:') }}
            </p>
            <code class="mt-2 block overflow-x-auto rounded bg-emerald-100 p-2 text-xs">{{ session('new_api_key') }}</code>
        </div>
    @endif

    <form method="post" action="{{ route('profile.api-keys.store') }}" class="mt-6 space-y-3">
        @csrf
        <div>
            <x-input-label for="api_key_name" :value="localized_text('Anahtar Adý', 'Key Name')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="api_key_name" name="api_key_name" type="text" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm" maxlength="80" required :placeholder="localized_text('Örn: Sunucu Uygulamasý', 'Example: Server App')" />
            <x-input-error class="mt-2 text-xs text-rose-600" :messages="$errors->get('api_key_name')" />
        </div>

        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
            {{ localized_text('Yeni API Anahtarý Oluþtur', 'Create New API Key') }}
        </button>
    </form>

    <div class="mt-6">
        <h3 class="text-sm font-semibold text-slate-700">{{ localized_text('Mevcut Anahtarlar', 'Existing Keys') }}</h3>
        <div class="mt-2 space-y-2">
            @forelse ($apiKeys as $key)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 px-3 py-2">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $key->name }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $key->key_prefix }}...
                            • {{ $key->is_active ? localized_text('Aktif', 'Active') : localized_text('Pasif', 'Inactive') }}
                            • {{ localized_text('Son kullaným', 'Last used') }}: {{ $key->last_used_at ? \Carbon\Carbon::parse($key->getRawOriginal('last_used_at'), 'UTC')->timezone(config('app.display_timezone', 'Europe/Istanbul'))->format('d.m.Y H:i') : '-' }}
                        </p>
                    </div>
                    @if ($key->is_active)
                        <form method="post" action="{{ route('profile.api-keys.destroy', $key) }}" onsubmit="return confirm('{{ localized_text('Anahtar pasif yapýlacak. Emin misiniz?', 'This key will be disabled. Continue?') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-300 bg-white px-3 py-1.5 text-xs font-semibold text-rose-700">
                                {{ localized_text('Pasif Yap', 'Disable') }}
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">{{ localized_text('Henüz API anahtarý oluþturmadýnýz.', 'You have not created any API keys yet.') }}</p>
            @endforelse
        </div>
    </div>
</section>


