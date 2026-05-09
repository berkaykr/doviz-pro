<section>
    <header>
        <h2 class="text-lg font-extrabold text-slate-900">
            {{ localized_text('Şifre Güncelleme', 'Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-slate-600">
            {{ localized_text('Hesap güvenliği için güçlü ve benzersiz bir şifre kullanın.', 'Use a strong and unique password for account security.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="localized_text('Mevcut Şifre', 'Current Password')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2 text-xs text-rose-600" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="localized_text('Yeni Şifre', 'New Password')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2 text-xs text-rose-600" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="localized_text('Yeni Şifre Tekrar', 'Confirm Password')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2 text-xs text-rose-600" />
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                {{ localized_text('Şifreyi Güncelle', 'Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-semibold text-emerald-700"
                >{{ localized_text('Şifre güncellendi.', 'Password updated.') }}</p>
            @endif
        </div>
    </form>
</section>
