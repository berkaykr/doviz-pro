<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ApiDocumentationController extends Controller
{
    public function show(): View
    {
        $docsEnabled = setting('api_docs_enabled', '1') === '1';
        $apiEnabled = setting('api_enabled', '1') === '1';

        return view('api.docs', [
            'docsEnabled' => $docsEnabled,
            'apiEnabled' => $apiEnabled,
            'defaultDailyLimit' => (int) setting('api_default_daily_limit', 1000),
            'minuteLimit' => (int) setting('api_rate_limit_per_minute', 60),
        ]);
    }
}
