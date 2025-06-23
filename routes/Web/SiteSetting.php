<?php

use App\Http\Controllers\SiteSettingController;
use Illuminate\Support\Facades\Route;

$prefix = 'site-setting';

Route::middleware(['auth'])->group(function () {
    // Show full list
    Route::get('/site-settings', [SiteSettingController::class, 'index'])->name('site-settings.index');

    // Show form to edit (1 or specific setting)
    Route::get('/site-settings/edit', [SiteSettingController::class, 'edit'])->name('site-settings.edit');

    // Handle update
    Route::post('/site-settings', [SiteSettingController::class, 'update'])->name('site-settings.update');
});
