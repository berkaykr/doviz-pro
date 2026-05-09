@php
    $logoPath = setting('logo_path');
    $logoWidth = $attributes->get('width', 130);
    $logoAttributes = $attributes->except('width');
@endphp

@if ($logoPath)
    <img src="{{ asset('storage/'.$logoPath) }}" alt="{{ setting('site_name', config('app.name')) }}" width="{{ $logoWidth }}">
@else
    <svg viewBox="0 0 72 72" xmlns="http://www.w3.org/2000/svg" width="{{ $logoWidth }}" {{ $logoAttributes }}>
        <defs>
            <linearGradient id="brandGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0f766e" />
                <stop offset="100%" stop-color="#0b132b" />
            </linearGradient>
        </defs>
        <rect width="72" height="72" rx="16" fill="url(#brandGradient)" />
        <text x="36" y="44" text-anchor="middle" font-size="28" font-weight="700" fill="white" font-family="Space Grotesk, sans-serif">DP</text>
    </svg>
@endif
