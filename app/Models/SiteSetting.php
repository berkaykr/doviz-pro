<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'group',
        'key',
        'value',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        if (! Schema::hasTable('site_settings')) {
            return $default;
        }

        $cached = Cache::remember(
            "setting:{$key}",
            now()->addMinutes(30),
            fn () => static::query()->where('key', $key)->value('value'),
        );

        return $cached ?? $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general'): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        static::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $value === null ? null : (string) $value,
            ],
        );

        Cache::forget("setting:{$key}");
        Cache::forget('settings:all');
    }

    /**
     * @return array<string, string|null>
     */
    public static function allAsKeyValue(): array
    {
        if (! Schema::hasTable('site_settings')) {
            return [];
        }

        /** @var array<string, string|null> $settings */
        $settings = Cache::remember(
            'settings:all',
            now()->addMinutes(30),
            fn () => static::query()->pluck('value', 'key')->toArray(),
        );

        return $settings;
    }

    public static function clearCache(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        $keys = static::query()->pluck('key');

        foreach ($keys as $key) {
            Cache::forget("setting:{$key}");
        }

        Cache::forget('settings:all');
    }
}
