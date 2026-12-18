<?php

use App\Enums\MinistryPage;
use App\Http\Controllers\ConstitutionController;
use App\Http\Controllers\GazetteController;
use App\Http\Controllers\LawController;
use App\Http\Controllers\MinistryOverviewController;
use App\Http\Controllers\NewsController;
use App\Http\Middleware\SetPublicLocale;
use App\Livewire\Home;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

Route::middleware(SetPublicLocale::class)->group(function (): void {
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');

    $locales = array_keys(Config::array('laravellocalization.supportedLocales'));
    Route::get('/{locale}/news', [NewsController::class, 'index'])->whereIn('locale', $locales)->name('news.localized.index');
    Route::get('/{locale}/news/{slug}', [NewsController::class, 'show'])->whereIn('locale', $locales)->name('news.localized.show');

    Route::get('/gazette', [GazetteController::class, 'index'])->name('gazette.index');
    Route::get('/gazette/{slug}', [GazetteController::class, 'show'])->name('gazette.show');
    Route::get('/{locale}/gazette', [GazetteController::class, 'index'])->whereIn('locale', $locales)->name('gazette.localized.index');
    Route::get('/{locale}/gazette/{slug}', [GazetteController::class, 'show'])->whereIn('locale', $locales)->name('gazette.localized.show');

    Route::get('/legislation/constitution', [ConstitutionController::class, 'show'])->name('legislation.index');
    Route::get('/legislation/constitution/pdf', [ConstitutionController::class, 'download'])->name('legislation.pdf');
    Route::get('/{locale}/legislation/constitution', [ConstitutionController::class, 'show'])
        ->whereIn('locale', $locales)->name('legislation.localized.index');
    Route::get('/{locale}/legislation/constitution/pdf', [ConstitutionController::class, 'download'])
        ->whereIn('locale', $locales)->name('legislation.localized.pdf');

    Route::get('/legislation/laws', [LawController::class, 'index'])->name('legislation.laws.index');
    Route::get('/legislation/laws/{slug}', [LawController::class, 'show'])->name('legislation.laws.show');
    Route::get('/legislation/laws/{slug}/pdf', [LawController::class, 'download'])->name('legislation.laws.pdf');
    Route::get('/{locale}/legislation/laws', [LawController::class, 'index'])
        ->whereIn('locale', $locales)->name('legislation.laws.localized.index');
    Route::get('/{locale}/legislation/laws/{slug}', [LawController::class, 'show'])
        ->whereIn('locale', $locales)->name('legislation.laws.localized.show');
    Route::get('/{locale}/legislation/laws/{slug}/pdf', [LawController::class, 'download'])
        ->whereIn('locale', $locales)->name('legislation.laws.localized.pdf');

    foreach (MinistryPage::cases() as $page) {
        Route::get('/ministry'.$page->path(), MinistryOverviewController::class)
            ->defaults('page', $page->value)->name('ministry.'.$page->routeSuffix());
        Route::get('/{locale}/ministry'.$page->path(), MinistryOverviewController::class)
            ->whereIn('locale', $locales)->defaults('page', $page->value)->name('ministry.localized.'.$page->routeSuffix());
    }
});

Route::livewire('/{locale?}', Home::class)
    ->whereIn('locale', array_keys(Config::array('laravellocalization.supportedLocales')))
    ->middleware(SetPublicLocale::class)
    ->name('home');
