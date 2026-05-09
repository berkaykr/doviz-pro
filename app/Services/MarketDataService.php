<?php

namespace App\Services;

use App\Models\MarketRecord;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class MarketDataService
{
    /**
     * @return array<string, mixed>
     */
    public function pullAndStore(): array
    {
        $payload = $this->fetchPayload();
        $fetchedAt = now('UTC');
        $sourceUpdateAt = $this->parseSourceDate(Arr::get($payload, 'Update_Date'));
        $rows = [];

        foreach ($payload as $code => $item) {
            if ($code === 'Update_Date' || ! is_array($item)) {
                continue;
            }

            $rows[] = [
                'code' => strtoupper((string) $code),
                'type' => Arr::get($item, 'Type'),
                'name' => normalize_market_name((string) $code, (string) Arr::get($item, 'Name', '')),
                'buying' => $this->toDecimal(Arr::get($item, 'Buying')),
                'selling' => $this->toDecimal(Arr::get($item, 'Selling')),
                'change_rate' => $this->toDecimal(Arr::get($item, 'Change')),
                'usd_price' => $this->toDecimal(Arr::get($item, 'USD_Price')),
                'try_price' => $this->toDecimal(Arr::get($item, 'TRY_Price')),
                'source_update_at' => $sourceUpdateAt,
                'fetched_at' => $fetchedAt,
                'payload' => json_encode($item, JSON_UNESCAPED_UNICODE),
                'created_at' => $fetchedAt,
                'updated_at' => $fetchedAt,
            ];
        }

        if ($rows === []) {
            throw new RuntimeException('API response does not contain storable rows.');
        }

        MarketRecord::query()->insert($rows);

        return [
            'count' => count($rows),
            'fetched_at' => $fetchedAt->toDateTimeString(),
            'source_update_at' => $sourceUpdateAt?->toDateTimeString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function fetchPayload(): array
    {
        $errors = [];

        foreach ($this->resolveSourceUrls() as $url) {
            try {
                $payload = $this->fetchFromUrlWithBackoff($url);

                if ($payload !== null) {
                    return $payload;
                }

                $errors[] = "[{$url}] Unexpected API format.";
            } catch (Throwable $exception) {
                $errors[] = "[{$url}] {$exception->getMessage()}";
            }
        }

        if ($errors === []) {
            throw new RuntimeException('Could not access any API source.');
        }

        throw new RuntimeException(
            'All API sources failed: '.implode(' | ', $errors),
        );
    }

    public function latestRecords(?array $symbols = null): Collection
    {
        return MarketRecord::query()
            ->latestSnapshot($symbols)
            ->orderBy('code')
            ->get();
    }

    /**
     * @return array<string, mixed>|null
     */
    private function fetchFromUrlWithBackoff(string $url): ?array
    {
        $attempts = max(1, (int) config('services.truncgil.retries', 5));
        $baseDelayMs = max(100, (int) config('services.truncgil.retry_delay_ms', 800));
        $lastError = null;

        for ($attempt = 1; $attempt <= $attempts; $attempt++) {
            try {
                $response = $this->buildRequest()->get($url);

                if (! $response->successful()) {
                    $lastError = "HTTP {$response->status()}";
                } else {
                    $payload = $this->normalizePayload($response->json());

                    if ($payload !== null) {
                        return $payload;
                    }

                    $lastError = trim($response->body()) === ''
                        ? 'Empty response body.'
                        : 'Unexpected payload schema.';
                }
            } catch (Throwable $exception) {
                $lastError = $exception->getMessage();
            }

            if ($attempt < $attempts) {
                $jitterMs = random_int(0, 250);
                $delayMs = (int) round(($baseDelayMs * (2 ** ($attempt - 1))) + $jitterMs);
                usleep($delayMs * 1000);
            }
        }

        throw new RuntimeException($lastError ?? 'Request failed.');
    }

    private function buildRequest(): PendingRequest
    {
        $request = Http::acceptJson()
            ->timeout(max(5, (int) config('services.truncgil.timeout', 15)))
            ->connectTimeout(max(2, (int) config('services.truncgil.connect_timeout', 7)))
            ->withHeaders([
                'User-Agent' => (string) config('services.truncgil.user_agent', 'DovizProBot/1.0'),
                'Accept' => 'application/json',
            ]);

        if ((bool) config('services.truncgil.force_ipv4', false)) {
            $request = $request->withOptions([
                'force_ip_resolve' => 'v4',
            ]);
        }

        return $request;
    }

    /**
     * @return list<string>
     */
    private function resolveSourceUrls(): array
    {
        $primaryUrl = trim((string) config('services.truncgil.url'));
        $configuredUrls = array_values(array_filter(
            array_map(
                static fn (mixed $url): string => trim((string) $url),
                (array) config('services.truncgil.urls', []),
            ),
            static fn (string $url): bool => $url !== '',
        ));

        $fallbackUrls = [
            'https://finans.truncgil.com/today.json',
            'https://finans.truncgil.com/v3/today.json',
            'https://finans.truncgil.com/v2/today.json',
        ];

        return array_values(array_unique(array_filter([
            $primaryUrl,
            ...$configuredUrls,
            ...$fallbackUrls,
        ])));
    }

    /**
     * @return array<string, mixed>|null
     */
    private function normalizePayload(mixed $payload): ?array
    {
        if (! is_array($payload)) {
            return null;
        }

        $updateDate = Arr::get($payload, 'Update_Date')
            ?? Arr::get($payload, 'update_date')
            ?? Arr::get($payload, 'updateDate');

        if (! is_string($updateDate) || trim($updateDate) === '') {
            return null;
        }

        if (! array_key_exists('Update_Date', $payload)) {
            $payload['Update_Date'] = $updateDate;
        }

        foreach ($payload as $key => $item) {
            if ($key !== 'Update_Date' && is_array($item)) {
                return $payload;
            }
        }

        return null;
    }

    private function parseSourceDate(mixed $value): ?Carbon
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d H:i:s', $value, config('app.display_timezone', 'Europe/Istanbul'))->utc();
        } catch (Throwable) {
            try {
                return Carbon::parse($value, config('app.display_timezone', 'Europe/Istanbul'))->utc();
            } catch (Throwable) {
                return null;
            }
        }
    }

    private function toDecimal(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value)) {
            $value = str_replace(',', '.', trim($value));
        }

        if (! is_numeric($value)) {
            return null;
        }

        return (float) $value;
    }
}
