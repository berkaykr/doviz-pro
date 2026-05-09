<?php

use App\Http\Controllers\Admin\AdSlotController;
use App\Http\Controllers\Admin\ApiManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Api\MarketApiController;
use App\Http\Controllers\Api\V1\MarketDataApiController;
use App\Http\Controllers\ApiDocumentationController;
use App\Http\Controllers\ConverterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MarketCategoryController;
use App\Http\Controllers\ProfileApiKeyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StorageProxyController;
use App\Http\Controllers\StaticPageController;
use Illuminate\Support\Facades\Route;

Route::get('/install', [InstallController::class, 'index'])->name('install.index');
Route::post('/install', [InstallController::class, 'store'])->name('install.store');
Route::get('/storage/{path}', StorageProxyController::class)
    ->where('path', '.*')
    ->name('storage.proxy');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cevirici', [ConverterController::class, 'index'])->name('converter');
Route::get('/coklu-ceviri', [ConverterController::class, 'multi'])->name('converter.multi');
Route::get('/doviz', [MarketCategoryController::class, 'currencies'])->name('markets.currencies');
Route::get('/altin', [MarketCategoryController::class, 'golds'])->name('markets.golds');
Route::get('/kripto', [MarketCategoryController::class, 'cryptos'])->name('markets.cryptos');
Route::get('/api-dokumantasyon', [ApiDocumentationController::class, 'show'])->name('api.docs');
Route::get('/sayfa/{slug}', [StaticPageController::class, 'show'])->name('pages.show');
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::prefix('api')->name('api.')->group(function (): void {
    Route::get('/live-stats', [MarketApiController::class, 'liveStats'])->name('live-stats');
    Route::get('/chart/{symbol}', [MarketApiController::class, 'chart'])->name('chart');

    Route::prefix('v1')->name('v1.')->middleware('api.key')->group(function (): void {
        Route::get('/quotes', [MarketDataApiController::class, 'quotes'])->name('quotes');
        Route::get('/quotes/{code}', [MarketDataApiController::class, 'quote'])->name('quotes.show');
        Route::get('/chart/{code}', [MarketDataApiController::class, 'chart'])->name('chart');
        Route::get('/stats', [MarketDataApiController::class, 'stats'])->name('stats');
    });
});

Route::get('/dashboard', function () {
    $user = request()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    if ($user->is_admin) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('profile.edit');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/api-keys', [ProfileApiKeyController::class, 'store'])->name('profile.api-keys.store');
    Route::delete('/profile/api-keys/{apiKey}', [ProfileApiKeyController::class, 'destroy'])->name('profile.api-keys.destroy');
});

Route::middleware(['auth', 'admin', 'admin.demo.lock'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/quotes', [QuoteController::class, 'index'])->name('quotes.index');
    Route::post('/quotes/fetch-now', [QuoteController::class, 'fetchNow'])->name('quotes.fetch-now');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/settings/demo-mode', [SettingController::class, 'updateDemoMode'])->name('settings.demo-mode.update');

    Route::get('/ads', [AdSlotController::class, 'index'])->name('ads.index');
    Route::put('/ads', [AdSlotController::class, 'update'])->name('ads.update');

    Route::get('/api', [ApiManagementController::class, 'index'])->name('api.index');
    Route::put('/api/settings', [ApiManagementController::class, 'updateSettings'])->name('api.settings.update');
    Route::put('/api/users/{user}', [ApiManagementController::class, 'updateUser'])->name('api.users.update');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
    Route::post('/users/ip-bans', [UserManagementController::class, 'storeIpBan'])->name('users.ip-bans.store');
    Route::put('/users/ip-bans/{ipBan}', [UserManagementController::class, 'updateIpBan'])->name('users.ip-bans.update');
    Route::delete('/users/ip-bans/{ipBan}', [UserManagementController::class, 'destroyIpBan'])->name('users.ip-bans.destroy');

    Route::resource('pages', PageController::class)->except(['show']);
});

require __DIR__.'/auth.php';
