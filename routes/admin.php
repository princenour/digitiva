<?php

use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentDownloadController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\TaskBoardController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\PreviewController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\QuoteConversionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\QuoteAttachmentController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::get('calendrier', CalendarController::class)->middleware('can:dashboard.view')->name('calendar');
    Route::get('notifications', NotificationController::class)->name('notifications');
    Route::get('documents/{document}/telecharger', DocumentDownloadController::class)->middleware('can:documents.manage')->whereNumber('document')->name('documents.download');
    Route::middleware('can:tasks.manage')->group(function () {
        Route::get('taches/tableau', [TaskBoardController::class, 'index'])->name('tasks.board');
        Route::patch('taches/{task}/statut', [TaskBoardController::class, 'move'])->whereNumber('task')->name('tasks.move');
    });

    Route::post('langue/{locale}', function (string $locale) {
        abort_unless(in_array($locale, config('app.supported_locales', ['fr']), true), 404);
        session(['admin_locale' => $locale]);

        return back();
    })->name('locale');

    Route::get('recherche', SearchController::class)->name('search');
    Route::get('profil', [ProfileController::class, 'edit'])->name('profile');
    Route::put('profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profil/mot-de-passe', [ProfileController::class, 'password'])->middleware('throttle:6,1')->name('profile.password');

    Route::get('finance', FinanceController::class)->middleware('can:finance.view')->name('finance');
    Route::get('statistiques', AnalyticsController::class)->middleware('can:analytics.view')->name('analytics');
    Route::middleware('can:reports.view')->group(function () {
        Route::get('rapports', [ReportController::class, 'index'])->name('reports');
        Route::get('rapports/{report}/export', [ReportController::class, 'export'])->name('reports.export');
    });
    Route::middleware('can:site.manage')->group(function () {
        Route::get('site', [SiteController::class, 'overview'])->name('site');
        Route::get('site/contenu', [SiteController::class, 'content'])->name('site.content');
        Route::put('site/contenu', [SiteController::class, 'update'])->name('site.content.update');
    });
    Route::post('devis/{quote}/convertir', QuoteConversionController::class)->middleware('can:quotes.manage')->whereNumber('quote')->name('quotes.convert');
    Route::get('apercu/articles/{post}', [PreviewController::class, 'post'])->middleware('can:posts.manage')->whereNumber('post')->name('preview.post');
    Route::get('apercu/realisations/{project}', [PreviewController::class, 'project'])->middleware('can:projects.manage')->whereNumber('project')->name('preview.project');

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
