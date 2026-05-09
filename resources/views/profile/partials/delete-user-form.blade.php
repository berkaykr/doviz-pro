<section class="space-y-5">
    <header>
        <h2 class="text-lg font-extrabold text-rose-700">
            {{ localized_text('Hesabı Sil', 'Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-slate-600">
            {{ localized_text('Hesabınızı sildiğinizde tüm veriler kalıcı olarak silinir. Bu işlem geri alınamaz.', 'When you delete your account, all data will be permanently removed. This action cannot be undone.') }}
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="rounded-xl border border-rose-300 bg-white px-4 py-2 text-sm font-semibold text-rose-700"
    >
        {{ localized_text('Hesabı Sil', 'Delete Account') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-extrabold text-slate-900">
                {{ localized_text('Hesabınızı silmek istediğinize emin misiniz?', 'Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-1 text-sm text-slate-600">
                {{ localized_text('Onaylamak için mevcut şifrenizi girin.', 'Enter your current password to confirm.') }}
            </p>

            <div class="mt-4">
                <x-input-label for="password" :value="localized_text('Şifre', 'Password')" class="text-sm font-semibold text-slate-700" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm"
                    :placeholder="localized_text('Şifre', 'Password')"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-xs text-rose-600" />
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <button type="button" x-on:click="$dispatch('close')" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700">
                    {{ localized_text('İptal', 'Cancel') }}
                </button>

                <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                    {{ localized_text('Hesabı Kalıcı Sil', 'Delete Account Permanently') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
