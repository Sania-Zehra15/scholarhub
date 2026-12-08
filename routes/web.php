<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CountryController as AdminCountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DegreeLevelController;
use App\Http\Controllers\Admin\FieldOfStudyController;
use App\Http\Controllers\Admin\PasswordController;
use App\Http\Controllers\Admin\ScholarshipController as AdminScholarshipController;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmissionController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Public\CountryController as PublicCountryController;
use App\Http\Controllers\Public\DeadlineController;
use App\Http\Controllers\Public\GuidanceController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LibraryController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\ScholarshipController as PublicScholarshipController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\SubmissionController as PublicSubmissionController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', HomeController::class)->name('home');
Route::get('/scholarships', [PublicScholarshipController::class, 'index'])->name('scholarships.index');
Route::get('/national', [PublicScholarshipController::class, 'national'])->name('scholarships.national');
Route::get('/international', [PublicScholarshipController::class, 'international'])->name('scholarships.international');
Route::get('/scholarships/{scholarship}', [PublicScholarshipController::class, 'show'])->name('scholarships.show');
Route::get('/deadlines', DeadlineController::class)->name('deadlines.index');
Route::get('/how-to-apply', [GuidanceController::class, 'howToApply'])->name('guidance.how-to-apply');
Route::get('/levels/{degreeLevel}', [GuidanceController::class, 'level'])->name('levels.show');

Route::get('/countries', [PublicCountryController::class, 'index'])->name('countries.index');
Route::get('/countries/{country}', [PublicCountryController::class, 'show'])->name('countries.show');

Route::get('/library/{type}', [LibraryController::class, 'index'])
    ->whereIn('type', ['guide', 'article', 'sample'])
    ->name('library.index');
Route::get('/library/{type}/{article}', [LibraryController::class, 'show'])
    ->whereIn('type', ['guide', 'article', 'sample'])
    ->name('library.show');

Route::get('/submit', [PublicSubmissionController::class, 'create'])->name('submissions.create');
Route::post('/submit', [PublicSubmissionController::class, 'store'])
    ->middleware('throttle:submit')
    ->name('submissions.store');

Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PageController::class, 'storeContact'])
    ->middleware('throttle:contact')
    ->name('pages.contact.store');
Route::get('/privacy', [PageController::class, 'privacy'])->name('pages.privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('pages.terms');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// Admin authentication & panel (no public registration)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.store');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

        Route::resource('countries', AdminCountryController::class)->except(['show']);
        Route::resource('degree-levels', DegreeLevelController::class)->except(['show']);
        Route::resource('fields-of-study', FieldOfStudyController::class)->except(['show']);

        Route::resource('scholarships', AdminScholarshipController::class)->except(['show']);
        Route::post('/scholarships/{scholarship}/duplicate', [AdminScholarshipController::class, 'duplicate'])
            ->name('scholarships.duplicate');
        Route::post('/scholarships/{scholarship}/verify', [AdminScholarshipController::class, 'verify'])
            ->name('scholarships.verify');

        Route::resource('articles', ArticleController::class)->except(['show']);
        Route::resource('submissions', AdminSubmissionController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
        Route::post('/messages/{message}/toggle-read', [ContactMessageController::class, 'toggleRead'])
            ->name('messages.toggle-read');
        Route::get('/verification', VerificationController::class)->name('verification.index');
    });
});
