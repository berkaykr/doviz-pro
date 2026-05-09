<?php

namespace App\Http\Controllers;

use App\Services\InstallerService;
use App\Support\InstallationState;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InstallController extends Controller
{
    public function index(): View|\Illuminate\Http\RedirectResponse
    {
        if (InstallationState::isInstalled()) {
            return redirect()->route('home');
        }

        return view('install.index', [
            'defaults' => [
                'app_name' => env('APP_NAME', 'Doviz Pro'),
                'app_url' => env('APP_URL', request()->getSchemeAndHttpHost()),
                'db_host' => env('DB_HOST', '127.0.0.1'),
                'db_port' => env('DB_PORT', '3306'),
                'db_database' => env('DB_DATABASE', 'doviz'),
                'db_username' => env('DB_USERNAME', 'root'),
                'db_password' => env('DB_PASSWORD', ''),
                'database_mode' => 'migrate_seed',
                'create_database_if_missing' => true,
            ],
        ]);
    }

    public function store(Request $request, InstallerService $installerService): View|\Illuminate\Http\RedirectResponse
    {
        if (InstallationState::isInstalled()) {
            return redirect()->route('home');
        }

        $validated = $request->validate([
            'app_name' => ['required', 'string', 'max:120'],
            'app_url' => ['required', 'url', 'max:255'],
            'db_host' => ['required', 'string', 'max:120'],
            'db_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'db_database' => ['required', 'string', 'max:120'],
            'db_username' => ['required', 'string', 'max:120'],
            'db_password' => ['nullable', 'string', 'max:255'],
            'database_mode' => ['required', Rule::in(['migrate_seed', 'sql_import'])],
            'create_database_if_missing' => ['nullable', 'boolean'],
            'sql_content' => ['nullable', 'string'],
            'sql_file' => ['nullable', 'file', 'max:51200'],
        ]);

        if ($validated['database_mode'] === 'sql_import') {
            $hasSqlFile = $request->hasFile('sql_file');
            $hasSqlContent = trim((string) ($validated['sql_content'] ?? '')) !== '';
            if (! $hasSqlFile && ! $hasSqlContent) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'sql_content' => localized_text(
                            'SQL import seçildi. Lütfen SQL dosyası yükleyin veya SQL içeriği yapıştırın.',
                            'SQL import is selected. Please upload a SQL file or paste SQL content.'
                        ),
                    ]);
            }
        }

        try {
            $demoAccounts = $installerService->install($validated, $request->file('sql_file'));
        } catch (\Throwable $exception) {
            return back()
                ->withInput()
                ->withErrors([
                    'installer' => localized_text('Kurulum başarısız: ', 'Installation failed: ').$exception->getMessage(),
                ]);
        }

        return view('install.completed', [
            'accounts' => $demoAccounts,
        ]);
    }
}
