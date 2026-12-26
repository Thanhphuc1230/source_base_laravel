<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\FileManagerController;

// Health check & Keep-alive ping route (siêu nhẹ 2 bytes cho cron-job & uptime monitors)
Route::match(['get', 'head'], '/ping', function () {
    return response('ok', 200)->header('Content-Type', 'text/plain');
})->name('ping');

Route::match(['get', 'head'], '/health', function () {
    return response('ok', 200)->header('Content-Type', 'text/plain');
})->name('health');

// Language switching
Route::group(['middleware' => 'web'], function () {
    Route::get('lang/{locale}', function ($locale = 'vi') {
        $supported = config('languages.supported', []);
        $aliases = ['vn' => 'vi', 'jp' => 'ja', 'kr' => 'ko', 'cn' => 'zh'];
        $norm = $aliases[$locale] ?? $locale;

        if (!array_key_exists($norm, $supported)) {
            abort(404);
        }

        $system = \App\Models\System::first();
        $activeLocales = $system->active_languages ?? array_keys($supported);
        if (!in_array($norm, $activeLocales, true)) {
            abort(404);
        }

        session()->put('locale', $norm);
        app()->setLocale($norm);

        return redirect()->back();
    })->name('lang');
});

// Sitemap
Route::get('/sitemap.xml', [\App\Http\Controllers\Frontend\SitemapController::class, 'index'])->name('sitemap.xml');

// Custom File Manager API Routes (with permission middleware)
// Package routes tại /filemanager được dùng cho CKEditor
// Custom routes này dùng cho API/tính năng tùy chỉnh với permission check
Route::group(['prefix' => 'admin/files', 'middleware' => ['web', 'auth', 'permission:system.view']], function () {
    Route::get('/', [FileManagerController::class, 'index'])->name('admin.files.index');
    Route::post('/upload', [FileManagerController::class, 'upload'])->name('admin.files.upload');
    Route::delete('/delete', [FileManagerController::class, 'delete'])->name('admin.files.delete');
    Route::post('/create-folder', [FileManagerController::class, 'createFolder'])->name('admin.files.create-folder');
    Route::get('/ckeditor', [FileManagerController::class, 'ckeditor'])->name('admin.files.ckeditor');
});

// UniSharp Laravel Filemanager Routes (CKEditor & Standalone LFM)
Route::group(['prefix' => 'filemanager', 'middleware' => ['web', 'checkAuth', 'permission:media.view']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
    Route::any('/upload', [\App\Http\Controllers\Admin\LfmUploadController::class, 'upload'])->name('unisharp.lfm.upload');
});
