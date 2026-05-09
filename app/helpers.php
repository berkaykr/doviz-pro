<?php

use App\Models\AdSlot;
use App\Models\SiteSetting;

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return SiteSetting::getValue($key, $default);
    }
}

if (! function_exists('ad_slot')) {
    function ad_slot(string $slotKey): string
    {
        return AdSlot::render($slotKey);
    }
}

if (! function_exists('localized_text')) {
    function localized_text(?string $trValue, ?string $enValue): string
    {
        if (app()->getLocale() === 'en') {
            return $enValue ?: ($trValue ?? '');
        }

        return $trValue ?: ($enValue ?? '');
    }
}

if (! function_exists('currency_symbol')) {
    function currency_symbol(?string $code = null, ?string $type = null): string
    {
        // API fiyatları TRY bazlı işlendiği için tüm fiyatlarda TL sembolü gösterilir.
        return "\u{20BA}";
    }
}

if (! function_exists('format_localized_number')) {
    function format_localized_number(float|int $value, int $precision = 4): string
    {
        $locale = app()->getLocale();

        if ($locale === 'en') {
            return number_format((float) $value, $precision, '.', ',');
        }

        return number_format((float) $value, $precision, ',', '.');
    }
}

if (! function_exists('format_market_value')) {
    function format_market_value(
        mixed $value,
        ?string $code = 'TRY',
        ?string $type = null,
        ?int $precision = null,
    ): string {
        if ($value === null || ! is_numeric($value)) {
            return '-';
        }

        $numeric = (float) $value;
        $precision ??= $numeric >= 1000 ? 2 : ($numeric >= 1 ? 4 : 6);

        return trim(format_localized_number($numeric, $precision).' '.currency_symbol($code, $type));
    }
}

if (! function_exists('format_change_percent')) {
    function format_change_percent(mixed $value): string
    {
        if ($value === null || ! is_numeric($value)) {
            return app()->getLocale() === 'en' ? '0.00%' : '0,00%';
        }

        $numeric = (float) $value;
        $prefix = $numeric > 0 ? '+' : '';

        return $prefix.format_localized_number($numeric, 2).'%';
    }
}

if (! function_exists('normalize_market_name')) {
    function normalize_market_name(?string $code, ?string $name): string
    {
        $code = strtoupper((string) $code);
        $name = trim((string) $name);

        $specific = [
            'GRA' => 'Gram Altın',
            'HAS' => 'Gram Has Altın',
            'GUMUS' => 'Gümüş',
            'ONS' => 'Ons Altın',
            'CEYREKALTIN' => 'Çeyrek Altın',
            'YARIMALTIN' => 'Yarım Altın',
            'TAMALTIN' => 'Tam Altın',
            'CUMHURIYETALTINI' => 'Cumhuriyet Altını',
            'ATAALTIN' => 'Ata Altın',
            '14AYARALTIN' => '14 Ayar Altın',
            '18AYARALTIN' => '18 Ayar Altın',
            'YIA' => '22 Ayar Bilezik',
            'IKIBUCUKALTIN' => 'İki Buçuk Altın',
            'BESLIALTIN' => 'Beşli Altın',
            'GREMSEALTIN' => 'Gremse Altın',
            'RESATALTIN' => 'Reşat Altın',
            'HAMITALTIN' => 'Hamit Altın',
            'GPL' => 'Gram Platin',
            'PAL' => 'Gram Paladyum',
            'XU100' => 'BIST 100',
            'DBITCOIN' => 'Dolar Bitcoin',
        ];

        if ($name === '' && isset($specific[$code])) {
            return $specific[$code];
        }

        if (isset($specific[$code])) {
            return $specific[$code];
        }

        // Name alanı tamamen büyük ve boşluksuz geldiyse okunabilir hale getir.
        if ($name !== '' && preg_match('/^[A-Z0-9_]+$/', $name) === 1) {
            $humanized = str_replace('_', ' ', $name);
            $humanized = preg_replace('/(?<=\d)(?=[A-Z])|(?<=[A-Z])(?=\d)/', ' ', $humanized);
            $humanized = preg_replace('/ALTIN/', ' Altın', (string) $humanized);
            $humanized = preg_replace('/AYAR/', ' Ayar ', (string) $humanized);
            $humanized = preg_replace('/BILEZIK/', ' Bilezik', (string) $humanized);
            $humanized = preg_replace('/GRAM/', 'Gram ', (string) $humanized);
            $humanized = preg_replace('/\s+/', ' ', (string) $humanized);
            $humanized = trim((string) $humanized);

            return mb_convert_case($humanized, MB_CASE_TITLE, 'UTF-8');
        }

        return $name !== '' ? $name : ($code !== '' ? $code : '-');
    }
}

if (! function_exists('market_display_code')) {
    function market_display_code(?string $code): string
    {
        return normalize_market_name($code, '');
    }
}

if (! function_exists('market_display_label')) {
    function market_display_label(?string $code, ?string $name): string
    {
        $codeLabel = market_display_code($code);
        $nameLabel = normalize_market_name($code, $name);

        if ($nameLabel === '' || $nameLabel === '-') {
            return $codeLabel;
        }

        if (mb_strtolower($codeLabel, 'UTF-8') === mb_strtolower($nameLabel, 'UTF-8')) {
            return $nameLabel;
        }

        return $codeLabel.' - '.$nameLabel;
    }
}
