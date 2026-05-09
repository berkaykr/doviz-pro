<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Support\InstallationState;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class InstallerService
{
    /**
     * @param  array{
     *  app_name:string,
     *  app_url:string,
     *  db_host:string,
     *  db_port:int|string,
     *  db_database:string,
     *  db_username:string,
     *  db_password:?string,
     *  database_mode:string,
     *  create_database_if_missing?:bool,
     *  sql_content?:string|null
     * }  $payload
     */
    public function install(array $payload, ?UploadedFile $sqlFile = null): array
    {
        $dbPassword = (string) ($payload['db_password'] ?? '');
        $dbPort = (string) ($payload['db_port'] ?? '3306');
        $envValues = [
            'APP_NAME' => $payload['app_name'],
            'APP_ENV' => 'production',
            'APP_DEBUG' => 'false',
            'APP_URL' => $payload['app_url'],
            'APP_KEY' => $this->generateAppKey(),
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $payload['db_host'],
            'DB_PORT' => $dbPort,
            'DB_DATABASE' => $payload['db_database'],
            'DB_USERNAME' => $payload['db_username'],
            'DB_PASSWORD' => $dbPassword,
            // Installer is web based, so file drivers are safer on shared hosting.
            'SESSION_DRIVER' => 'file',
            'CACHE_STORE' => 'file',
            'QUEUE_CONNECTION' => 'sync',
        ];

        $this->writeEnvFile($envValues);
        $this->applyRuntimeConfiguration($envValues);
        $this->ensureDatabaseConnection($payload);

        if ($payload['database_mode'] === 'sql_import') {
            $sql = $this->resolveSqlPayload($payload, $sqlFile);
            $this->importSql($sql);
            $this->ensureDemoUsers();
            $this->ensureBaseSettings();
        } else {
            $this->safeArtisanCall('migrate', ['--force' => true]);
            $this->safeArtisanCall('db:seed', ['--force' => true]);
        }

        $this->safeArtisanCall('storage:link');
        $this->safeArtisanCall('optimize:clear');

        $demoAccounts = [
            [
                'role' => 'Admin',
                'email' => 'admin@dovizpro.local',
                'password' => 'Admin12345!',
            ],
            [
                'role' => 'Demo User',
                'email' => 'user@dovizpro.local',
                'password' => 'User12345!',
            ],
        ];

        InstallationState::markInstalled([
            'app_name' => $payload['app_name'],
            'app_url' => $payload['app_url'],
            'database' => $payload['db_database'],
            'demo_accounts' => $demoAccounts,
        ]);

        return $demoAccounts;
    }

    /**
     * @param  array<string, string>  $values
     */
    private function writeEnvFile(array $values): void
    {
        $path = base_path('.env');
        $content = is_file($path) ? (string) file_get_contents($path) : '';
        $lines = preg_split('/\r\n|\n|\r/', $content);
        if (! is_array($lines)) {
            $lines = [];
        }

        $keyToIndex = [];
        foreach ($lines as $index => $line) {
            if (preg_match('/^\s*([A-Z0-9_]+)\s*=/', (string) $line, $matches) === 1) {
                $keyToIndex[$matches[1]] = $index;
            }
        }

        foreach ($values as $key => $value) {
            $newLine = $key.'='.$this->normalizeEnvValue($value);
            if (array_key_exists($key, $keyToIndex)) {
                $lines[$keyToIndex[$key]] = $newLine;
            } else {
                $lines[] = $newLine;
            }
        }

        file_put_contents($path, rtrim(implode(PHP_EOL, $lines)).PHP_EOL);
    }

    private function normalizeEnvValue(string $value): string
    {
        if ($value === '') {
            return '';
        }

        if (preg_match('/^[A-Za-z0-9_\-.:\/]+$/', $value) === 1) {
            return $value;
        }

        $escaped = str_replace(['\\', '"'], ['\\\\', '\"'], $value);

        return "\"{$escaped}\"";
    }

    /**
     * @param  array<string, string>  $envValues
     */
    private function applyRuntimeConfiguration(array $envValues): void
    {
        foreach ($envValues as $key => $value) {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        Config::set('app.name', $envValues['APP_NAME']);
        Config::set('app.url', $envValues['APP_URL']);
        Config::set('app.key', $envValues['APP_KEY']);
        Config::set('database.default', 'mysql');
        Config::set('database.connections.mysql.host', $envValues['DB_HOST']);
        Config::set('database.connections.mysql.port', (int) $envValues['DB_PORT']);
        Config::set('database.connections.mysql.database', $envValues['DB_DATABASE']);
        Config::set('database.connections.mysql.username', $envValues['DB_USERNAME']);
        Config::set('database.connections.mysql.password', $envValues['DB_PASSWORD']);
        Config::set('session.driver', 'file');
        Config::set('cache.default', 'file');

        DB::purge('mysql');
    }

    /**
     * @param  array{
     *  db_host:string,
     *  db_port:int|string,
     *  db_database:string,
     *  db_username:string,
     *  db_password:?string,
     *  create_database_if_missing?:bool
     * }  $payload
     */
    private function ensureDatabaseConnection(array $payload): void
    {
        $createDatabase = (bool) ($payload['create_database_if_missing'] ?? false);

        try {
            DB::connection('mysql')->getPdo();
            return;
        } catch (\Throwable $exception) {
            if (! $createDatabase || ! $this->isUnknownDatabaseException($exception)) {
                throw new RuntimeException('Veritabanı bağlantısı kurulamadı: '.$exception->getMessage(), 0, $exception);
            }
        }

        $host = (string) $payload['db_host'];
        $port = (string) $payload['db_port'];
        $database = str_replace('`', '``', (string) $payload['db_database']);
        $username = (string) $payload['db_username'];
        $password = (string) ($payload['db_password'] ?? '');

        $pdo = new \PDO(
            "mysql:host={$host};port={$port};charset=utf8mb4",
            $username,
            $password,
            [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            ]
        );
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        DB::purge('mysql');

        try {
            DB::connection('mysql')->getPdo();
        } catch (\Throwable $exception) {
            throw new RuntimeException('Veritabanı oluşturuldu ancak bağlantı kurulamadı: '.$exception->getMessage(), 0, $exception);
        }
    }

    private function isUnknownDatabaseException(\Throwable $exception): bool
    {
        $message = mb_strtolower($exception->getMessage(), 'UTF-8');

        return str_contains($message, 'unknown database')
            || str_contains($message, 'sqlstate[hy000] [1049]');
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function resolveSqlPayload(array $payload, ?UploadedFile $sqlFile): string
    {
        if ($sqlFile instanceof UploadedFile) {
            $content = (string) file_get_contents($sqlFile->getRealPath());
            if (trim($content) !== '') {
                return $content;
            }
        }

        $content = (string) ($payload['sql_content'] ?? '');
        if (trim($content) !== '') {
            return $content;
        }

        throw new RuntimeException('SQL içeriği bulunamadı. Dosya yükleyin veya SQL metnini yapıştırın.');
    }

    private function importSql(string $sql): void
    {
        $pdo = DB::connection('mysql')->getPdo();
        $normalized = preg_replace('/^\s*--.*$/m', '', $sql);
        $normalized = preg_replace('/^\s*#.*$/m', '', (string) $normalized);
        $normalized = trim((string) $normalized);

        if ($normalized === '') {
            throw new RuntimeException('SQL içeriği boş görünüyor.');
        }

        try {
            $pdo->exec('SET FOREIGN_KEY_CHECKS=0;');
            $pdo->exec($normalized);
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1;');
        } catch (\Throwable $exception) {
            throw new RuntimeException('SQL içe aktarma sırasında hata oluştu: '.$exception->getMessage(), 0, $exception);
        }
    }

    private function ensureDemoUsers(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        $columns = array_flip(Schema::getColumnListing('users'));
        $now = now();

        $this->upsertUser(
            $columns,
            'admin@dovizpro.local',
            'Admin User',
            'Admin12345!',
            true,
            -1,
            $now
        );

        $this->upsertUser(
            $columns,
            'user@dovizpro.local',
            'Demo User',
            'User12345!',
            false,
            1000,
            $now
        );
    }

    /**
     * @param  array<string, int>  $columns
     */
    private function upsertUser(
        array $columns,
        string $email,
        string $name,
        string $password,
        bool $isAdmin,
        int $dailyLimit,
        \Illuminate\Support\Carbon $now
    ): void {
        $payload = [];

        if (isset($columns['name'])) {
            $payload['name'] = $name;
        }
        if (isset($columns['password'])) {
            $payload['password'] = Hash::make($password);
        }
        if (isset($columns['is_admin'])) {
            $payload['is_admin'] = $isAdmin;
        }
        if (isset($columns['api_enabled'])) {
            $payload['api_enabled'] = true;
        }
        if (isset($columns['api_daily_limit'])) {
            $payload['api_daily_limit'] = $dailyLimit;
        }
        if (isset($columns['demo_mod'])) {
            $payload['demo_mod'] = null;
        }
        if (isset($columns['email_verified_at'])) {
            $payload['email_verified_at'] = $now;
        }
        if (isset($columns['updated_at'])) {
            $payload['updated_at'] = $now;
        }

        $existing = DB::table('users')->where('email', $email)->first();
        if ($existing) {
            DB::table('users')->where('id', $existing->id)->update($payload);
            return;
        }

        if (isset($columns['email'])) {
            $payload['email'] = $email;
        }
        if (isset($columns['created_at'])) {
            $payload['created_at'] = $now;
        }

        DB::table('users')->insert($payload);
    }

    private function ensureBaseSettings(): void
    {
        if (! Schema::hasTable('site_settings')) {
            return;
        }

        SiteSetting::setValue('site_name', SiteSetting::getValue('site_name', 'Döviz Pro'));
        SiteSetting::setValue('api_enabled', SiteSetting::getValue('api_enabled', '1'));
        SiteSetting::setValue('api_docs_enabled', SiteSetting::getValue('api_docs_enabled', '1'));
        SiteSetting::setValue('api_default_daily_limit', SiteSetting::getValue('api_default_daily_limit', '1000'));
    }

    /**
     * @param  array<string, mixed>  $arguments
     */
    private function safeArtisanCall(string $command, array $arguments = []): void
    {
        try {
            Artisan::call($command, $arguments);
        } catch (\Throwable) {
            // Shared hosting environments may block some operations.
        }
    }

    private function generateAppKey(): string
    {
        return 'base64:'.base64_encode(random_bytes(32));
    }
}

