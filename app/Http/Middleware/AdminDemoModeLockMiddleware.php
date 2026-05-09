<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class AdminDemoModeLockMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') || $request->isMethod('HEAD') || $request->isMethod('OPTIONS')) {
            return $next($request);
        }

        if (! Schema::hasTable('site_settings') || setting('demo_mode', '0') !== '1') {
            return $next($request);
        }

        $routeName = (string) $request->route()?->getName();
        $user = $request->user();
        $canManageDemoMode = Schema::hasColumn('users', 'demo_mod') && (bool) ($user?->demo_mod);

        if ($routeName === 'admin.settings.demo-mode.update' && $canManageDemoMode) {
            return $next($request);
        }

        $message = localized_text(
            'Demo mod aktifken yönetim panelindeki ayarlar değiştirilemez.',
            'Admin settings cannot be changed while demo mode is enabled.',
        );

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'message' => $message,
            ], Response::HTTP_FORBIDDEN);
        }

        return redirect()
            ->back()
            ->withErrors(['demo_mode' => $message]);
    }
}

