<?php

use App\Http\Controllers\Site;
use App\Http\Middleware\TranslateContent;
use Illuminate\Support\Facades\Route;

// Le contenu (services, articles, formations…) est servi dans la langue choisie, avec repli sur le français.
Route::middleware(TranslateContent::class)->group(function () {
    Route::get('/', Site\HomeController::class)->name('home');

    Route::get('/services', [Site\ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{service:slug}', [Site\ServiceController::class, 'show'])->name('services.show');

    Route::get('/realisations', [Site\ProjectController::class, 'index'])->name('projects.index');
    Route::get('/realisations/{project:slug}', [Site\ProjectController::class, 'show'])->name('projects.show');

    Route::get('/blog', [Site\BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{post:slug}', [Site\BlogController::class, 'show'])->name('blog.show');

    Route::get('/academy', [Site\AcademyController::class, 'index'])->name('academy.index');
    Route::get('/academy/{course:slug}', [Site\AcademyController::class, 'show'])->name('academy.show');
    Route::post('/academy/{course:slug}/inscription', [Site\AcademyController::class, 'enroll'])
        ->middleware('throttle:6,10')->name('academy.enroll');

    Route::get('/equipe', Site\TeamController::class)->name('team');

    Route::get('/contact', [Site\ContactController::class, 'create'])->name('contact');
    Route::post('/contact', [Site\ContactController::class, 'store'])->middleware('throttle:5,10')->name('contact.store');

    Route::get('/sitemap.xml', [Site\SeoController::class, 'sitemap'])->name('sitemap');
    Route::get('/robots.txt', [Site\SeoController::class, 'robots'])->name('robots');

    Route::post('/langue/{locale}', function (string $locale) {
        abort_unless(in_array($locale, config('app.supported_locales', ['fr']), true), 404);
        session(['locale' => $locale]);

        return back();
    })->name('locale');
});
