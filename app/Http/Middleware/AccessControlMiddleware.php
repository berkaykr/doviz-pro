<?php

namespace App\Http\Middleware;

use App\Models\IpBan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class AccessControlMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if (Schema::hasTable('ip_bans')) {
                $ipAddress = (string) $request->ip();
                if ($ipAddress !== '') {
                    $ban = IpBan::findActiveForIp($ipAddress);
                    if ($ban) {
                        $ban->registerHit();
                        abort(Response::HTTP_FORBIDDEN, localized_text('Bu IP adresi engellendi.', 'This IP address has been banned.'));
                    }
                }
            }

            $user = $request->user();
            if (
                $user
                && Schema::hasColumn('users', 'is_banned')
                && (bool) $user->is_banned
            ) {
                Auth::guard('web')->logout();

                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                abort(Response::HTTP_FORBIDDEN, localized_text('Hesabınız banlandı.', 'Your account has been banned.'));
            }
        } catch (\Throwable) {
            // Installer phase or missing tables should not block the request.
        }

        return $next($request);
    }
}

