<?php

namespace App\Console\Commands;

use App\Models\MarketRecord;
use Illuminate\Console\Command;

class NormalizeMarketNames extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'market:normalize-names {--dry-run : Sadece değişecek kayıt sayısını gösterir}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'market_records tablosundaki isimleri okunabilir ve standart hale getirir';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $total = 0;
        $changed = 0;

        MarketRecord::query()
            ->select(['id', 'code', 'name'])
            ->orderBy('id')
            ->chunkById(500, function ($records) use (&$total, &$changed, $dryRun): void {
                foreach ($records as $record) {
                    $total++;

                    $normalizedName = normalize_market_name($record->code, $record->name);
                    if ($normalizedName === $record->name) {
                        continue;
                    }

                    $changed++;

                    if (! $dryRun) {
                        $record->update(['name' => $normalizedName]);
                    }
                }
            });

        if ($dryRun) {
            $this->info("Dry run tamamlandı: {$total} kayıt tarandı, {$changed} kayıt güncellenecek.");

            return self::SUCCESS;
        }

        $this->info("İşlem tamamlandı: {$total} kayıt tarandı, {$changed} kayıt güncellendi.");

        return self::SUCCESS;
    }
}
