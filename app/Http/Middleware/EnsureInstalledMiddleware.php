<?php

namespace App\Http\Middleware;

use App\Support\InstallationState;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Symfony\Component\HttpFoundation\Response;

class EnsureInstalledMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->runningInConsole() || app()->runningUnitTests()) {
            return $next($request);
        }

        $installed = InstallationState::isInstalled();
        $isInstallPath = $request->is('install') || $request->is('install/*');

        if (! $installed) {
            // Session/cache tables may not exist before installation.
            Config::set('session.driver', 'file');
            Config::set('cache.default', 'file');
        }

        if (! $installed && ! $isInstallPath) {
            return redirect()->route('install.index');
        }

        if ($installed && $isInstallPath) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
