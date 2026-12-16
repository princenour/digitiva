<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\QuoteAttachmentController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::middleware('can:media.manage')->group(function () {
        Route::get('medias', [MediaController::class, 'index'])->name('media.index');
        Route::post('medias', [MediaController::class, 'store'])->name('media.store');
        Route::put('medias/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('medias/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
    });

    Route::get('devis/{id}/piece-jointe', QuoteAttachmentController::class)
        ->middleware('can:quotes.manage')->whereNumber('id')->name('quotes.attachment');

    Route::middleware('can:settings.manage')->group(function () {
        Route::get('parametres', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('parametres', [SettingsController::class, 'update'])->name('settings.update');
    });

    // Moteur CRUD générique : /admin/{resource}, défini dans config/admin.php.
    $keys = implode('|', array_keys(config('admin.resources')));
    Route::prefix('{resource}')->where(['resource' => $keys, 'id' => '[0-9]+'])->name('resource.')->group(function () {
        Route::get('/', [ResourceController::class, 'index'])->name('index');
        Route::get('creer', [ResourceController::class, 'create'])->name('create');
        Route::post('/', [ResourceController::class, 'store'])->name('store');
        Route::get('{id}', [ResourceController::class, 'show'])->name('show');
        Route::get('{id}/modifier', [ResourceController::class, 'edit'])->name('edit');
        Route::put('{id}', [ResourceController::class, 'update'])->name('update');
        Route::delete('{id}', [ResourceController::class, 'destroy'])->name('destroy');
    });
});
