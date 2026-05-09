<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900">
        <main class="mx-auto flex min-h-screen w-full max-w-3xl items-center justify-center px-6 py-12">
            <section class="w-full rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-cyan-700">Doviz Pro</p>
                <h1 class="mt-2 text-3xl font-black text-slate-900">Uygulama Hazır</h1>
                <p class="mt-3 text-sm text-slate-600">
                    Sistem sadece açık tema ile çalışacak şekilde yapılandırıldı.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-2">
                    @if (Route::has('home'))
                        <a href="{{ route('home') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">
                            Ana Sayfa
                        </a>
                    @endif

                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">
                                Panel
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">
                                Giriş
                            </a>
                        @endauth
                    @endif
                </div>
            </section>
        </main>
    </body>
</html>
