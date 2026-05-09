@extends('layouts.admin')

@section('content')
    <section class="mb-6">
        <h1 class="section-title">{{ localized_text('Adsense Reklam Alanları', 'Adsense Ad Slots') }}</h1>
        <p class="mt-2 text-sm text-slate-600">
            {{ localized_text('Site üzerindeki reklam slotlarını ayrı ayrı açıp kapatabilir, kodlarını yönetebilirsiniz.', 'Enable/disable each ad slot and manage embed codes.') }}
        </p>
    </section>

    <form method="POST" action="{{ route('admin.ads.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        @foreach ($slots as $slot)
            <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $slot->title }}</h2>
                        <p class="text-sm text-slate-500">{{ $slot->slot_key }} · {{ $slot->description }}</p>
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700">
                        <input type="checkbox" name="slots[{{ $slot->id }}][is_active]" value="1" @checked($slot->is_active) class="rounded border-slate-300">
                        {{ localized_text('Aktif', 'Active') }}
                    </label>
                </div>
                <textarea
                    name="slots[{{ $slot->id }}][html_code]"
                    rows="5"
                    class="w-full rounded-xl border-slate-300 font-mono text-xs"
                    placeholder="<ins class='adsbygoogle' ...></ins>"
                >{{ old("slots.{$slot->id}.html_code", $slot->html_code) }}</textarea>
            </section>
        @endforeach

        <div>
            <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">
                {{ localized_text('Reklam Ayarlarını Kaydet', 'Save Ad Settings') }}
            </button>
        </div>
    </form>
@endsection
