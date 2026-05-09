<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ApiKey extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'key_prefix',
        'key_hash',
        'is_active',
        'last_used_at',
        'expires_at',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'key_hash',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(ApiRequestUsage::class);
    }

    /**
     * @return array{0: self, 1: string}
     */
    public static function generateForUser(User $user, string $name): array
    {
        do {
            $plainKey = 'dvp_'.Str::random(48);
            $hash = hash('sha256', $plainKey);
            $exists = static::query()->where('key_hash', $hash)->exists();
        } while ($exists);

        $apiKey = static::query()->create([
            'user_id' => $user->id,
            'name' => $name,
            'key_prefix' => substr($plainKey, 0, 12),
            'key_hash' => $hash,
            'is_active' => true,
        ]);

        return [$apiKey, $plainKey];
    }
}
