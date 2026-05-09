<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class ApiRequestUsage extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'api_key_id',
        'usage_date',
        'request_count',
        'last_request_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'usage_date' => 'date',
            'request_count' => 'integer',
            'last_request_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function apiKey(): BelongsTo
    {
        return $this->belongsTo(ApiKey::class);
    }

    public static function incrementFor(ApiKey $apiKey, ?Carbon $moment = null): int
    {
        $moment ??= now();
        $date = $moment->toDateString();

        $usage = static::query()->firstOrNew([
            'api_key_id' => $apiKey->id,
            'usage_date' => $date,
        ]);

        if (! $usage->exists) {
            $usage->user_id = $apiKey->user_id;
            $usage->request_count = 0;
        }

        $usage->request_count = ((int) $usage->request_count) + 1;
        $usage->last_request_at = $moment;
        $usage->save();

        return (int) $usage->request_count;
    }
}
