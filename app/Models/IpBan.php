<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IpBan extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'ip_address',
        'reason',
        'is_active',
        'expires_at',
        'last_hit_at',
        'hit_count',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'expires_at' => 'datetime',
            'last_hit_at' => 'datetime',
            'hit_count' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where(function (Builder $subQuery): void {
                $subQuery->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
    }

    public static function findActiveForIp(string $ipAddress): ?self
    {
        return static::query()
            ->active()
            ->where('ip_address', $ipAddress)
            ->first();
    }

    public function registerHit(): void
    {
        $this->forceFill([
            'last_hit_at' => now(),
            'hit_count' => ((int) $this->hit_count) + 1,
        ])->save();
    }
}

