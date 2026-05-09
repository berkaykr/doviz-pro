<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = ['tr', 'en'];
        $defaultLocale = 'tr';

        $sessionLocale = (string) $request->session()->get('locale', '');
        $cookieLocale = (string) $request->cookie('locale', '');
        $locale = $defaultLocale;

        if (in_array($sessionLocale, $supportedLocales, true)) {
            $locale = $sessionLocale;
        } elseif (in_array($cookieLocale, $supportedLocales, true)) {
            $locale = $cookieLocale;
            $request->session()->put('locale', $locale);
        } else {
            $request->session()->put('locale', $defaultLocale);
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
