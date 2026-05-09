<x-guest-layout>
    <x-auth-session-status class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="localized_text('Ad Soyad', 'Name')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="name" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm text-slate-900" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs text-rose-600" />
        </div>

        <div>
            <x-input-label for="email" :value="localized_text('E-posta', 'Email')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="email" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm text-slate-900" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-600" />
        </div>

        <div>
            <x-input-label for="password" :value="localized_text('Şifre', 'Password')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="password" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm text-slate-900" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-rose-600" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="localized_text('Şifre Tekrar', 'Confirm Password')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="password_confirmation" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm text-slate-900" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-xs text-rose-600" />
        </div>

        <div class="pt-1">
            <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                {{ localized_text('Kayıt Ol', 'Register') }}
            </button>
        </div>

        <p class="text-center text-sm text-slate-600">
            {{ localized_text('Zaten hesabınız var mı?', 'Already have an account?') }}
            <a href="{{ route('login') }}" class="font-bold text-indigo-700 hover:text-indigo-900">
                {{ localized_text('Giriş Yap', 'Sign In') }}
            </a>
        </p>
    </form>
</x-guest-layout>
