<?php

namespace App\Console\Commands;

use App\Models\MarketRecord;
use App\Services\MarketDataService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class FetchMarketData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'market:fetch {--force : Bu saatte veri varsa da zorla cek}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Finans API verilerini çekip market_records tablosuna kaydeder';

    /**
     * Execute the console command.
     */
    public function handle(MarketDataService $marketDataService): int
    {
        $lock = Cache::lock('market:fetch:lock', 240);

        if (! $lock->get()) {
            $this->warn('Market fetch zaten calisiyor. Bu calisma atlandi.');

            return self::SUCCESS;
        }

        try {
            if (! $this->option('force') && $this->hasSuccessfulFetchForCurrentHour()) {
                $this->info('Bu saat icin basarili cekim zaten mevcut, atlandi.');

                return self::SUCCESS;
            }

            $result = $marketDataService->pullAndStore();

            $this->info(
                sprintf(
                    '%s kayıt eklendi. Kaynak güncelleme: %s',
                    (string) $result['count'],
                    (string) ($result['source_update_at'] ?? 'bilinmiyor'),
                ),
            );

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            report($exception);
            $this->error($exception->getMessage());

            return self::FAILURE;
        } finally {
            $lock->release();
        }
    }

    private function hasSuccessfulFetchForCurrentHour(): bool
    {
        $latestFetchedAt = MarketRecord::query()->max('fetched_at');

        if (! is_string($latestFetchedAt) || trim($latestFetchedAt) === '') {
            return false;
        }

        try {
            $latest = Carbon::parse($latestFetchedAt, 'UTC');
        } catch (\Throwable) {
            return false;
        }

        return $latest->greaterThanOrEqualTo(now('UTC')->startOfHour());
    }
}
