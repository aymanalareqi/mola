<?php

use App\Http\Middleware\SetPublicLocale;
use App\Livewire\Home;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

Route::livewire('/{locale?}', Home::class)
    ->whereIn('locale', array_keys(Config::array('laravellocalization.supportedLocales')))
    ->middleware(SetPublicLocale::class)
    ->name('home');
