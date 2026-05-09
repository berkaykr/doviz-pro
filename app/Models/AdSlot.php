<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AdSlot extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slot_key',
        'title',
        'description',
        'is_active',
        'html_code',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function render(string $slotKey): string
    {
        if (! Schema::hasTable('ad_slots')) {
            return '';
        }

        /** @var ?self $slot */
        $slot = Cache::remember(
            "ad_slot:{$slotKey}",
            now()->addMinutes(15),
            fn () => static::query()
                ->where('slot_key', $slotKey)
                ->where('is_active', true)
                ->first(),
        );

        if (! $slot) {
            return '';
        }

        $htmlCode = trim((string) $slot->html_code);
        if ($htmlCode !== '') {
            return $htmlCode;
        }

        $bannerUrl = asset('images/ads.jpg');
        $altText = e($slot->title ?: 'Reklam');

        return '<img src="'.$bannerUrl.'" alt="'.$altText.'" width="728" height="90" style="width:100%;max-width:728px;height:auto;" loading="lazy" decoding="async">';
    }

    public static function clearCache(): void
    {
        if (! Schema::hasTable('ad_slots')) {
            return;
        }

        $keys = static::query()->pluck('slot_key');

        foreach ($keys as $key) {
            Cache::forget("ad_slot:{$key}");
        }
    }
}
