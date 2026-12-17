<?php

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
});

Route::livewire('/{locale?}', Home::class)
    ->whereIn('locale', array_keys(Config::array('laravellocalization.supportedLocales')))
    ->middleware(SetPublicLocale::class)
    ->name('home');
