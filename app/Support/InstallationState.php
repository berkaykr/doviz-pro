<?php

namespace App\Support;

use Illuminate\Support\Facades\Schema;

class InstallationState
{
    private static ?bool $installed = null;

    public static function lockPath(): string
    {
        return storage_path('app/installed.lock');
    }

    public static function isInstalled(): bool
    {
        if (self::$installed !== null) {
            return self::$installed;
        }

        // Fresh hosting deployment may not have .env yet.
        // In that case always show installer, even if a stale lock file exists.
        if (! is_file(base_path('.env'))) {
            return self::$installed = false;
        }

        if (is_file(self::lockPath())) {
            return self::$installed = true;
        }

        // Existing installations may not have the lock file yet.
        if (self::looksInstalledFromDatabase()) {
            self::markInstalled([
                'detected' => true,
                'installed_at' => now()->toDateTimeString(),
            ]);

            return self::$installed = true;
        }

        return self::$installed = false;
    }

    public static function markInstalled(array $meta = []): void
    {
        $directory = dirname(self::lockPath());
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents(
            self::lockPath(),
            json_encode($meta + ['installed_at' => now()->toDateTimeString()], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        self::$installed = true;
    }

    private static function looksInstalledFromDatabase(): bool
    {
        if ((string) env('DB_DATABASE', '') === '') {
            return false;
        }

        try {
            return Schema::hasTable('users') && Schema::hasTable('site_settings');
        } catch (\Throwable) {
            return false;
        }
    }
}
