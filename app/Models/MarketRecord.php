<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;

class MarketRecord extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'type',
        'name',
        'buying',
        'selling',
        'change_rate',
        'usd_price',
        'try_price',
        'source_update_at',
        'fetched_at',
        'payload',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'buying' => 'float',
            'selling' => 'float',
            'change_rate' => 'float',
            'usd_price' => 'float',
            'try_price' => 'float',
            'source_update_at' => 'datetime',
            'fetched_at' => 'datetime',
            'payload' => 'array',
        ];
    }

    public function scopeLatestSnapshot(Builder $query, ?array $symbols = null): Builder
    {
        $subQuery = static::query()
            ->selectRaw('code as snapshot_code, MAX(fetched_at) as latest_fetched_at')
            ->groupBy('code');

        if ($symbols !== null && $symbols !== []) {
            $subQuery->whereIn('code', $symbols);
        }

        return $query
            ->joinSub($subQuery, 'latest_snapshot', function (JoinClause $join): void {
                $join->on('market_records.code', '=', 'latest_snapshot.snapshot_code')
                    ->on('market_records.fetched_at', '=', 'latest_snapshot.latest_fetched_at');
            })
            ->select('market_records.*');
    }

    protected function effectivePrice(): Attribute
    {
        return Attribute::make(
            get: fn () => (float) ($this->selling ?? $this->try_price ?? $this->buying ?? 0),
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): string => normalize_market_name(
                (string) ($attributes['code'] ?? ''),
                is_string($value) ? $value : '',
            ),
        );
    }

    protected function fetchedAtIstanbul(): Attribute
    {
        return Attribute::make(
            get: fn (): ?Carbon => $this->parseUtcColumnAsIstanbul('fetched_at'),
        );
    }

    protected function sourceUpdateAtIstanbul(): Attribute
    {
        return Attribute::make(
            get: fn (): ?Carbon => $this->parseUtcColumnAsIstanbul('source_update_at'),
        );
    }

    private function parseUtcColumnAsIstanbul(string $column): ?Carbon
    {
        $rawValue = $this->getRawOriginal($column);
        $displayTimezone = (string) config('app.display_timezone', 'Europe/Istanbul');

        if (! is_string($rawValue) || trim($rawValue) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d H:i:s', $rawValue, 'UTC')->timezone($displayTimezone);
        } catch (\Throwable) {
            try {
                return Carbon::parse($rawValue, 'UTC')->timezone($displayTimezone);
            } catch (\Throwable) {
                return null;
            }
        }
    }
}
