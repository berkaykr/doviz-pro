<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use App\Models\ApiRequestUsage;
use App\Models\IpBan;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Schema::hasTable('ip_bans')) {
            $ipAddress = (string) $request->ip();
            if ($ipAddress !== '') {
                $ipBan = IpBan::findActiveForIp($ipAddress);
                if ($ipBan) {
                    $ipBan->registerHit();

                    return $this->errorResponse(
                        status: Response::HTTP_FORBIDDEN,
                        message: localized_text('Bu IP adresi engellendi.', 'This IP address has been banned.'),
                    );
                }
            }
        }

        if (! Schema::hasTable('api_keys') || ! Schema::hasTable('api_request_usages')) {
            return $this->errorResponse(
                status: Response::HTTP_SERVICE_UNAVAILABLE,
                message: 'API altyapısı henüz hazır değil.',
            );
        }

        if (setting('api_enabled', '1') !== '1') {
            return $this->errorResponse(
                status: Response::HTTP_SERVICE_UNAVAILABLE,
                message: 'API servisi şu anda kapalı.',
            );
        }

        // Dokümantasyon kapalıysa API kullanımı da engellenir.
        if (setting('api_docs_enabled', '1') !== '1') {
            return $this->errorResponse(
                status: Response::HTTP_FORBIDDEN,
                message: 'API kullanımı yönetici tarafından durduruldu.',
            );
        }

        $plainKey = trim((string) ($request->header('X-API-KEY') ?: $request->query('api_key', '')));
        if ($plainKey === '') {
            return $this->errorResponse(
                status: Response::HTTP_UNAUTHORIZED,
                message: 'API anahtarı zorunludur. X-API-KEY başlığı gönderin.',
            );
        }

        $apiKey = ApiKey::query()
            ->with('user')
            ->where('key_hash', hash('sha256', $plainKey))
            ->where('is_active', true)
            ->first();

        if (! $apiKey || ! $apiKey->user) {
            return $this->errorResponse(
                status: Response::HTTP_UNAUTHORIZED,
                message: 'API anahtarı geçersiz.',
            );
        }

        if ($apiKey->expires_at && $apiKey->expires_at->isPast()) {
            return $this->errorResponse(
                status: Response::HTTP_UNAUTHORIZED,
                message: 'API anahtarının süresi dolmuş.',
            );
        }

        $user = $apiKey->user;
        if (Schema::hasColumn('users', 'is_banned') && (bool) $user->is_banned) {
            return $this->errorResponse(
                status: Response::HTTP_FORBIDDEN,
                message: localized_text('Hesabınız banlandı.', 'Your account has been banned.'),
            );
        }

        if (! $user->api_enabled) {
            return $this->errorResponse(
                status: Response::HTTP_FORBIDDEN,
                message: 'Bu kullanıcı için API erişimi pasif.',
            );
        }

        $dailyLimit = (int) ($user->api_daily_limit ?? setting('api_default_daily_limit', 1000));
        $today = now()->toDateString();
        $todayUsage = (int) ApiRequestUsage::query()
            ->where('user_id', $user->id)
            ->where('usage_date', $today)
            ->sum('request_count');

        if ($dailyLimit !== -1 && $todayUsage >= $dailyLimit) {
            return $this->errorResponse(
                status: Response::HTTP_TOO_MANY_REQUESTS,
                message: 'Günlük API isteği limitiniz doldu.',
                headers: [
                    'X-API-Daily-Limit' => (string) $dailyLimit,
                    'X-API-Daily-Used' => (string) $todayUsage,
                    'X-API-Daily-Remaining' => '0',
                ],
            );
        }

        $minuteLimit = max(1, min(10000, (int) setting('api_rate_limit_per_minute', 60)));
        $minuteRateKey = "api:minute:{$apiKey->id}";

        if (RateLimiter::tooManyAttempts($minuteRateKey, $minuteLimit)) {
            return $this->errorResponse(
                status: Response::HTTP_TOO_MANY_REQUESTS,
                message: 'Dakikalık API istek limiti aşıldı.',
            );
        }

        RateLimiter::hit($minuteRateKey, 60);

        ApiRequestUsage::incrementFor($apiKey);
        $newUsage = (int) ApiRequestUsage::query()
            ->where('user_id', $user->id)
            ->where('usage_date', $today)
            ->sum('request_count');
        $apiKey->forceFill(['last_used_at' => now()])->save();

        $request->attributes->set('api_key', $apiKey);
        $request->setUserResolver(fn () => $user);

        $response = $next($request);

        $response->headers->set('X-API-Daily-Limit', (string) $dailyLimit);
        $response->headers->set('X-API-Daily-Used', (string) $newUsage);
        $response->headers->set(
            'X-API-Daily-Remaining',
            (string) ($dailyLimit === -1 ? -1 : max(0, $dailyLimit - $newUsage)),
        );
        $response->headers->set('X-API-Minute-Limit', (string) $minuteLimit);

        return $response;
    }

    /**
     * @param  array<string, string>  $headers
     */
    private function errorResponse(int $status, string $message, array $headers = []): JsonResponse
    {
        return response()->json([
            'ok' => false,
            'message' => $message,
        ], $status, $headers);
    }
}
