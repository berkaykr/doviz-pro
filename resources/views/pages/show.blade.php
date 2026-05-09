@extends('layouts.public')

@section('content')
    <section class="grid gap-8 lg:grid-cols-[1fr_300px]">
        <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            <h1 class="section-title">{{ $page->localizedTitle() }}</h1>
            @php
                $pageBody = $page->localizedBody();
                $hasHtml = $pageBody !== strip_tags($pageBody);
            @endphp
            <div class="prose mt-5 max-w-none prose-slate">
                {!! $hasHtml ? $pageBody : nl2br(e($pageBody)) !!}
            </div>
        </article>

        <aside class="space-y-4">
            @if (ad_slot('page_sidebar') !== '')
                <div class="justify-items-center">{!! ad_slot('page_sidebar') !!}</div>
            @endif

            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <h3 class="text-sm font-bold uppercase text-slate-500">{{ __('site.pages') }}</h3>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($navigationPages as $navPage)
                        <li>
                            <a
                                href="{{ route('pages.show', $navPage->slug) }}"
                                class="text-slate-700 hover:text-slate-900 {{ $navPage->id === $page->id ? 'font-bold' : '' }}"
                            >
                                {{ $navPage->localizedTitle() }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </section>
@endsection
