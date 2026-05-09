<x-guest-layout>
    <x-auth-session-status class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="localized_text('E-posta', 'Email')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="email" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm text-slate-900" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-600" />
        </div>

        <div>
            <x-input-label for="password" :value="localized_text('Şifre', 'Password')" class="text-sm font-semibold text-slate-700" />
            <x-text-input id="password" class="mt-1 block w-full rounded-xl border-slate-300 px-3 py-2 text-sm text-slate-900" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-rose-600" />
        </div>

        <div class="flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span>{{ localized_text('Beni hatırla', 'Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-indigo-700 hover:text-indigo-900" href="{{ route('password.request') }}">
                    {{ localized_text('Şifremi unuttum', 'Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="pt-1">
            <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                {{ localized_text('Giriş Yap', 'Log in') }}
            </button>
        </div>

        @if (Route::has('register'))
            <p class="text-center text-sm text-slate-600">
                {{ localized_text('Hesabınız yok mu?', 'No account yet?') }}
                <a href="{{ route('register') }}" class="font-bold text-indigo-700 hover:text-indigo-900">
                    {{ localized_text('Kayıt Ol', 'Create Account') }}
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
