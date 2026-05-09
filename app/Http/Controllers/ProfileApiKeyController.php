<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ProfileApiKeyController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('api_keys')) {
            return back()->withErrors(['api_key' => 'API altyapısı henüz hazır değil.']);
        }

        if (setting('api_enabled', '1') !== '1' || setting('api_docs_enabled', '1') !== '1') {
            return back()->withErrors(['api_key' => 'API kullanımı şu anda kapalı.']);
        }

        $validated = $request->validate([
            'api_key_name' => ['required', 'string', 'max:80'],
        ]);

        [$apiKey, $plainKey] = ApiKey::generateForUser($request->user(), $validated['api_key_name']);

        return back()
            ->with('status', 'API anahtarı oluşturuldu.')
            ->with('new_api_key', $plainKey)
            ->with('new_api_key_name', $apiKey->name);
    }

    public function destroy(Request $request, ApiKey $apiKey): RedirectResponse
    {
        if (! Schema::hasTable('api_keys')) {
            return back()->withErrors(['api_key' => 'API altyapısı henüz hazır değil.']);
        }

        abort_unless($apiKey->user_id === $request->user()->id, 403);

        $apiKey->update([
            'is_active' => false,
        ]);

        return back()->with('status', 'API anahtarı pasif yapıldı.');
    }
}
