<?php

namespace App\Http\Controllers;

use App\Models\StaticPage;
use Illuminate\View\View;

class StaticPageController extends Controller
{
    public function show(string $slug): View
    {
        $page = StaticPage::query()
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('pages.show', [
            'page' => $page,
            'metaTitle' => $page->localizedMetaTitle(),
            'metaDescription' => $page->localizedMetaDescription(),
        ]);
    }
}
