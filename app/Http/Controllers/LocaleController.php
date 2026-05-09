<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        $defaultLocale = 'tr';
        $locale = in_array($locale, ['tr', 'en'], true)
            ? $locale
            : $defaultLocale;

        session(['locale' => $locale]);

        return redirect()->back()->withCookie(cookie()->forever('locale', $locale));
    }
}
