<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold leading-tight text-slate-800">
                    {{ localized_text('Profil ve Hesap Yönetimi', 'Profile and Account Management') }}
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    {{ localized_text('Profil, güvenlik ve API ayarlarınızı tek ekrandan yönetin.', 'Manage your profile, security and API settings from one screen.') }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Hesap Durumu', 'Account Status') }}</p>
                <p class="mt-2 text-lg font-black text-slate-900">{{ localized_text('Aktif', 'Active') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('API Erişimi', 'API Access') }}</p>
                <p class="mt-2 text-lg font-black text-slate-900">{{ $apiAccessEnabled ? localized_text('Açık', 'Enabled') : localized_text('Kapalı', 'Disabled') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Günlük API Limiti', 'Daily API Limit') }}</p>
                <p class="mt-2 text-lg font-black text-slate-900">{{ $apiDailyLimit === -1 ? localized_text('Sınırsız', 'Unlimited') : number_format($apiDailyLimit, 0, ',', '.') }}</p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-slate-500">{{ localized_text('Bugünkü API Kullanımı', 'Today API Usage') }}</p>
                <p class="mt-2 text-lg font-black text-slate-900">{{ number_format((int) $apiTodayUsage, 0, ',', '.') }}</p>
            </article>
        </section>

        <div class="grid gap-6 xl:grid-cols-3">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                @include('profile.partials.update-password-form')
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-3">
                @include('profile.partials.manage-api-keys-form')
            </section>

            <section class="rounded-2xl border border-rose-300 bg-white p-5 shadow-sm xl:col-span-3">
                @include('profile.partials.delete-user-form')
            </section>
        </div>
    </div>
</x-app-layout>
