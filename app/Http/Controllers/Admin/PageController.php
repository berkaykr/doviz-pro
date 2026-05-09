<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaticPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => StaticPage::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.create', [
            'page' => new StaticPage(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        StaticPage::query()->create($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Bilgi sayfası oluşturuldu.');
    }

    public function edit(StaticPage $page): View
    {
        return view('admin.pages.edit', [
            'page' => $page,
        ]);
    }

    public function update(Request $request, StaticPage $page): RedirectResponse
    {
        $data = $this->validatedData($request, $page);
        $page->update($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Bilgi sayfası güncellendi.');
    }

    public function destroy(StaticPage $page): RedirectResponse
    {
        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('status', 'Bilgi sayfası silindi.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?StaticPage $page = null): array
    {
        $data = $request->validate([
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('static_pages', 'slug')->ignore($page?->id),
            ],
            'title_tr' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'body_tr' => ['required', 'string'],
            'body_en' => ['nullable', 'string'],
            'meta_title_tr' => ['nullable', 'string', 'max:160'],
            'meta_title_en' => ['nullable', 'string', 'max:160'],
            'meta_description_tr' => ['nullable', 'string', 'max:255'],
            'meta_description_en' => ['nullable', 'string', 'max:255'],
            'menu_position' => ['required', Rule::in(['header', 'footer'])],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['menu_position'] = $data['menu_position'] ?? 'header';
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
