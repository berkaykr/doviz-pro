@extends('layouts.admin')

@section('content')
    <section class="mb-6">
        <h1 class="section-title">{{ localized_text('Bilgi Sayfasını Düzenle', 'Edit Info Page') }}</h1>
    </section>

    <form method="POST" action="{{ route('admin.pages.update', $page) }}" class="space-y-5">
        @csrf
        @method('PUT')
        @include('admin.pages._form')

        <button type="submit" class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">
            {{ localized_text('Değişiklikleri Kaydet', 'Save Changes') }}
        </button>
    </form>
@endsection
