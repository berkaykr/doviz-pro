<section>
    <header>
        <h2 class="text-lg font-extrabold text-slate-900">
            {{ localized_text('Profil Bilgileri', 'Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-slate-600">
            {{ localized_text('Ad, e-posta ve temel hesap bilgilerinizi güncelleyin.', 'Update your name, email and basic account details.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="localized_text('Ad Soyad', 'Name')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 text-xs text-rose-600" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="localized_text('E-posta', 'Email')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2 text-xs text-rose-600" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl border border-amber-300 bg-amber-50 px-3 py-2 text-sm text-amber-900">
                    <p>
                        {{ localized_text('E-posta adresiniz doğrulanmamış.', 'Your email address is unverified.') }}
                    </p>

                    <button form="send-verification" class="mt-1 font-semibold underline">
                        {{ localized_text('Doğrulama e-postasını tekrar gönder', 'Re-send verification email') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-semibold text-emerald-700">
                            {{ localized_text('Yeni doğrulama bağlantısı e-posta adresinize gönderildi.', 'A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                {{ localized_text('Kaydet', 'Save') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-semibold text-emerald-700"
                >{{ localized_text('Profil güncellendi.', 'Profile updated.') }}</p>
            @endif
        </div>
    </form>
</section>
