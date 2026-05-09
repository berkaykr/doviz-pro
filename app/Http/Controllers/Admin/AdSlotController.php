<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdSlot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdSlotController extends Controller
{
    /**
     * @var array<int, array<string, string>>
     */
    private const DEFAULT_SLOTS = [
        [
            'slot_key' => 'home_top',
            'title' => 'Anasayfa Üst',
            'description' => 'Hero bölümünün altındaki reklam alanı.',
        ],
        [
            'slot_key' => 'home_middle',
            'title' => 'Anasayfa Orta',
            'description' => 'Tablolar ile bilgi bölümleri arasında gösterilir.',
        ],
        [
            'slot_key' => 'converter_top',
            'title' => 'Çevirici Üst',
            'description' => 'Para/altın çevirici sayfasının üst kısmı.',
        ],
        [
            'slot_key' => 'multi_converter_top',
            'title' => 'Çoklu Çeviri Üst',
            'description' => 'Çoklu çeviri sayfasındaki reklam alanı.',
        ],
        [
            'slot_key' => 'markets_currencies_top',
            'title' => 'Döviz Sayfası Üst',
            'description' => 'Döviz piyasa sayfasındaki reklam alanı.',
        ],
        [
            'slot_key' => 'markets_golds_top',
            'title' => 'Altın Sayfası Üst',
            'description' => 'Altın piyasa sayfasındaki reklam alanı.',
        ],
        [
            'slot_key' => 'markets_cryptos_top',
            'title' => 'Kripto Sayfası Üst',
            'description' => 'Kripto piyasa sayfasındaki reklam alanı.',
        ],
        [
            'slot_key' => 'page_sidebar',
            'title' => 'Bilgi Sayfası',
            'description' => 'Statik içerik sayfalarında sağ bölüm.',
        ],
        [
            'slot_key' => 'footer_banner',
            'title' => 'Footer Banner',
            'description' => 'Sayfa altındaki geniş reklam alanı.',
        ],
    ];

    public function index(): View
    {
        foreach (self::DEFAULT_SLOTS as $slot) {
            AdSlot::query()->updateOrCreate(
                ['slot_key' => $slot['slot_key']],
                [
                    'title' => $slot['title'],
                    'description' => $slot['description'],
                ],
            );
        }

        return view('admin.ads.index', [
            'slots' => AdSlot::query()->orderBy('slot_key')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'slots' => ['required', 'array'],
        ]);

        $slots = AdSlot::query()->get();

        foreach ($slots as $slot) {
            $slotInput = $request->input("slots.{$slot->id}", []);

            $slot->update([
                'is_active' => $request->boolean("slots.{$slot->id}.is_active"),
                'html_code' => $slotInput['html_code'] ?? null,
            ]);
        }

        AdSlot::clearCache();

        return redirect()
            ->route('admin.ads.index')
            ->with('status', 'Reklam alanları güncellendi.');
    }
}
