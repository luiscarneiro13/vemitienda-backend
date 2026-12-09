<?php

use App\Http\Controllers\Admin\ClientQuoteProposalController;
use App\Http\Controllers\Admin\ClientSurveySummaryController;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCatalog\PublicCatalogController;
use App\Http\Controllers\PublicCatalog\StoreDirectoryController;
use App\Http\Controllers\PublicClientSurveyController;
use Dedoc\Scramble\Scramble;
use Illuminate\Support\Facades\Route;

Route::get('/', StoreDirectoryController::class)->name('home');
Route::view('/manual-usuario', 'manual-usuario')->name('manual.usuario');
Route::view('/privacidad', 'legal.privacidad')->name('legal.privacidad');
Route::view('/terminos', 'legal.terminos')->name('legal.terminos');
Route::view('/eliminar-cuenta', 'legal.eliminar')->name('legal.eliminar');

Route::get('/encuesta/{token}', [PublicClientSurveyController::class, 'show'])
    ->name('public.client-surveys.show');
Route::patch('/encuesta/{token}/autosave', [PublicClientSurveyController::class, 'autosave'])
    ->middleware('throttle:60,1')
    ->name('public.client-surveys.autosave');
Route::post('/encuesta/{token}/submit', [PublicClientSurveyController::class, 'submit'])
    ->middleware('throttle:10,1')
    ->name('public.client-surveys.submit');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/profile/api-tokens', [ApiTokenController::class, 'store'])->name('api-tokens.store');
    Route::delete('/profile/api-tokens/{tokenId}', [ApiTokenController::class, 'destroy'])->name('api-tokens.destroy');

    Route::get('/admin/client-surveys/{survey}/summary', ClientSurveySummaryController::class)
        ->name('admin.client-surveys.summary');

    Route::get('/admin/client-quotes/{quote}/proposal', ClientQuoteProposalController::class)
        ->name('admin.client-quotes.proposal');
});

if (class_exists(Scramble::class)) {
    Scramble::registerUiRoute('docs')->name('scramble.docs.ui');
    Scramble::registerJsonSpecificationRoute('docs.json')->name('scramble.docs.document');
}

if (class_exists(Scramble::class)) {
    Scramble::registerUiRoute('docs')->name('scramble.docs.ui');
    Scramble::registerJsonSpecificationRoute('docs.json')->name('scramble.docs.document');
}

Route::prefix('c')->name('public.catalog.')->middleware('throttle:public-catalog')->group(function () {
    Route::post('{companySlug}/{branchUuid}/track-order', [PublicCatalogController::class, 'trackOrder'])
        ->middleware('throttle:public-catalog-write')
        ->where('companySlug', '[a-z0-9\-]+')
        ->whereUuid('branchUuid')
        ->name('track_order');

    Route::get('{companySlug}/{branchUuid}', [PublicCatalogController::class, 'show'])
        ->where('companySlug', '[a-z0-9\-]+')
        ->whereUuid('branchUuid')
        ->name('show');

    Route::get('{companySlug}/og-logo.jpg', [PublicCatalogController::class, 'ogLogo'])
        ->where('companySlug', '[a-z0-9\-]+')
        ->name('og_logo');

    // Cualquier otra forma (sin UUID, UUID inválido, segmentos extra) => error
    Route::get('{any?}', [PublicCatalogController::class, 'invalid'])
        ->where('any', '.*')
        ->name('invalid');
});

require __DIR__.'/auth.php';
