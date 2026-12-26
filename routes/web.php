<?php

use App\Enums\LegalCatalog;
use App\Enums\MinistryPage;
use App\Enums\PublicationType;
use App\Http\Controllers\ConstitutionController;
use App\Http\Controllers\ElectronicServiceRequestController;
use App\Http\Controllers\ElectronicServicesController;
use App\Http\Controllers\GazetteController;
use App\Http\Controllers\GazettePurchaseController;
use App\Http\Controllers\LegalCatalogController;
use App\Http\Controllers\LegalLibraryController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\MediaGalleryController;
use App\Http\Controllers\MinistryOverviewController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\PublicSearchController;
use App\Http\Controllers\ServiceRequestFollowUpController;
use App\Http\Middleware\SetPublicLocale;
use App\Livewire\Contact;
use App\Livewire\Home;
use App\Livewire\LegalConsultation;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

foreach ([
    'law-categories' => 'categories?tab=laws',
    'regulation-types' => 'document-types?tab=regulations',
    'agreement-categories' => 'categories?tab=agreements',
    'agreement-types' => 'document-types?tab=agreements',
    'treaty-categories' => 'categories?tab=treaties',
    'treaty-types' => 'document-types?tab=treaties',
] as $previous => $tab) {
    $target = '/admin/legislation-classifications/'.$tab;
    Route::redirect('/admin/'.$previous, $target);
    Route::redirect('/admin/legislation-classifications/'.$previous, $target);
}

Route::middleware(SetPublicLocale::class)->group(function (): void {
    $locales = array_keys(Config::array('laravellocalization.supportedLocales'));

    Route::livewire('/contact', Contact::class)->name('contact.index');
    Route::livewire('/{locale}/contact', Contact::class)->whereIn('locale', $locales)->name('contact.localized.index');

    Route::view('/services', 'services.chat')->name('services.index');
    Route::view('/{locale}/services', 'services.chat')->whereIn('locale', $locales)->name('services.localized.index');
    Route::get('/services/directory', ElectronicServicesController::class)->name('services.directory');
    Route::get('/{locale}/services/directory', ElectronicServicesController::class)->whereIn('locale', $locales)->name('services.localized.directory');
    Route::livewire('/services/legal-consultation', LegalConsultation::class)->name('services.consultation');
    Route::livewire('/{locale}/services/legal-consultation', LegalConsultation::class)->whereIn('locale', $locales)->name('services.localized.consultation');

    foreach ([
        '/services/legal-consultation' => 'consultation',
        '/services/requests' => 'request',
    ] as $prefix => $group) {
        foreach ([
            ['GET', '/follow-up', 'followUp', 'follow-up'],
            ['POST', '/follow-up', 'sendLink', 'send-link'],
            ['GET', '/{serviceRequest}/access', 'access', 'access'],
            ['POST', '/{serviceRequest}/access', 'redeem', 'redeem'],
            ['GET', '/{serviceRequest}', 'conversation', 'conversation'],
            ['POST', '/{serviceRequest}/reply', 'reply', 'reply'],
            ['GET', '/{serviceRequest}/attachments/{field}', 'attachment', 'attachment'],
        ] as [$method, $path, $action, $suffix]) {
            $name = $group.'-'.$suffix;
            $uri = $prefix.$path;
            Route::match([$method], $uri, [ServiceRequestFollowUpController::class, $action])
                ->whereNumber(['serviceRequest', 'field'])->name('services.'.$name);
            Route::match([$method], '/{locale}'.$uri, [ServiceRequestFollowUpController::class, $action])
                ->whereIn('locale', $locales)->whereNumber(['serviceRequest', 'field'])->name('services.localized.'.$name);
        }
    }

    Route::get('/services/{service}/request', [ElectronicServiceRequestController::class, 'create'])->name('services.apply');
    Route::post('/services/{service}/request', [ElectronicServiceRequestController::class, 'store'])->name('services.submit');
    Route::get('/{locale}/services/{service}/request', [ElectronicServiceRequestController::class, 'create'])
        ->whereIn('locale', $locales)->name('services.localized.apply');
    Route::post('/{locale}/services/{service}/request', [ElectronicServiceRequestController::class, 'store'])
        ->whereIn('locale', $locales)->name('services.localized.submit');
    Route::get('/services/{service}', [ElectronicServicesController::class, 'show'])->name('services.show');
    Route::get('/{locale}/services/{service}', [ElectronicServicesController::class, 'show'])
        ->whereIn('locale', $locales)->name('services.localized.show');

    Route::get('/search', PublicSearchController::class)->name('search.index');
    Route::get('/{locale}/search', PublicSearchController::class)->whereIn('locale', $locales)->name('search.localized.index');

    foreach (['news', 'events', 'press-releases'] as $section) {
        Route::get('/'.$section, [MediaController::class, 'index'])->defaults('media', $section)->name($section.'.index');
        Route::get('/'.$section.'/{slug}', [MediaController::class, 'show'])->defaults('media', $section)->name($section.'.show');
        Route::get('/{locale}/'.$section, [MediaController::class, 'index'])
            ->whereIn('locale', $locales)->defaults('media', $section)->name($section.'.localized.index');
        Route::get('/{locale}/'.$section.'/{slug}', [MediaController::class, 'show'])
            ->whereIn('locale', $locales)->defaults('media', $section)->name($section.'.localized.show');
    }

    Route::get('/awareness/{slug}', [MediaController::class, 'show'])
        ->defaults('media', 'awareness')->name('awareness.show');
    Route::get('/{locale}/awareness/{slug}', [MediaController::class, 'show'])
        ->whereIn('locale', $locales)->defaults('media', 'awareness')->name('awareness.localized.show');

    Route::get('/news/{slug}/videos/{clip}/stream', [MediaController::class, 'streamNewsVideo'])
        ->whereNumber('clip')->name('news.video-stream');
    Route::get('/{locale}/news/{slug}/videos/{clip}/stream', [MediaController::class, 'streamNewsVideo'])
        ->whereIn('locale', $locales)->whereNumber('clip')->name('news.localized.video-stream');

    foreach (['photos' => ['albums', 'album'], 'videos' => ['videos', 'video']] as $section => [$index, $show]) {
        Route::get('/'.$section, [MediaGalleryController::class, $index])->name($section.'.index');
        Route::get('/'.$section.'/{slug}', [MediaGalleryController::class, $show])->name($section.'.show');
        Route::get('/{locale}/'.$section, [MediaGalleryController::class, $index])->whereIn('locale', $locales)->name($section.'.localized.index');
        Route::get('/{locale}/'.$section.'/{slug}', [MediaGalleryController::class, $show])->whereIn('locale', $locales)->name($section.'.localized.show');
    }

    Route::get('/videos/{slug}/stream', [MediaGalleryController::class, 'stream'])->name('videos.stream');
    Route::get('/{locale}/videos/{slug}/stream', [MediaGalleryController::class, 'stream'])->whereIn('locale', $locales)->name('videos.localized.stream');

    Route::get('/gazette', [GazetteController::class, 'index'])->name('gazette.index');
    Route::view('/gazette/sections/about', 'gazette.about')->name('gazette.about');
    Route::get('/gazette/{slug}', [GazetteController::class, 'show'])->name('gazette.show');
    Route::get('/{locale}/gazette', [GazetteController::class, 'index'])->whereIn('locale', $locales)->name('gazette.localized.index');
    Route::view('/{locale}/gazette/sections/about', 'gazette.about')->whereIn('locale', $locales)->name('gazette.localized.about');
    Route::get('/{locale}/gazette/{slug}', [GazetteController::class, 'show'])->whereIn('locale', $locales)->name('gazette.localized.show');
    Route::get('/gazette/{slug}/purchase', [GazettePurchaseController::class, 'redirectToPurchase'])->name('gazette.purchase');
    Route::post('/gazette/{slug}/purchase', [GazettePurchaseController::class, 'store'])->middleware('throttle:5,1')->name('gazette.purchase.store');
    Route::get('/{locale}/gazette/{slug}/purchase', [GazettePurchaseController::class, 'redirectToPurchase'])
        ->whereIn('locale', $locales)->name('gazette.localized.purchase');
    Route::post('/{locale}/gazette/{slug}/purchase', [GazettePurchaseController::class, 'store'])
        ->whereIn('locale', $locales)->middleware('throttle:5,1')->name('gazette.localized.purchase.store');
    Route::get('/gazette/purchases/{reference}/download', [GazettePurchaseController::class, 'download'])
        ->whereUuid('reference')->middleware('signed')->name('gazette.purchases.download');

    foreach (PublicationType::cases() as $type) {
        $path = $type === PublicationType::Research ? '/publications' : '/publications/'.$type->value;
        $name = $type->routeName();

        Route::get($path, [PublicationController::class, 'index'])->defaults('type', $type->value)->name($name);
        Route::get('/{locale}'.$path, [PublicationController::class, 'index'])
            ->whereIn('locale', $locales)->defaults('type', $type->value)->name(str_replace('publications.', 'publications.localized.', $name));
    }

    Route::get('/publications/archive', [PublicationController::class, 'index'])->name('publications.archive');
    Route::get('/{locale}/publications/archive', [PublicationController::class, 'index'])
        ->whereIn('locale', $locales)->name('publications.localized.archive');

    Route::get('/publications/{slug}/pdf', [PublicationController::class, 'download'])->name('publications.download');
    Route::get('/{locale}/publications/{slug}/pdf', [PublicationController::class, 'download'])
        ->whereIn('locale', $locales)->name('publications.localized.download');

    Route::get('/legal-library', [LegalLibraryController::class, 'index'])->name('legal-library.index');
    Route::get('/legal-library/{slug}/pdf', [LegalLibraryController::class, 'download'])->name('legal-library.download');
    Route::get('/{locale}/legal-library', [LegalLibraryController::class, 'index'])
        ->whereIn('locale', $locales)->name('legal-library.localized.index');
    Route::get('/{locale}/legal-library/{slug}/pdf', [LegalLibraryController::class, 'download'])
        ->whereIn('locale', $locales)->name('legal-library.localized.download');

    Route::get('/legislation/constitution', [ConstitutionController::class, 'show'])->name('legislation.index');
    Route::get('/legislation/constitution/pdf', [ConstitutionController::class, 'download'])->name('legislation.pdf');
    Route::get('/{locale}/legislation/constitution', [ConstitutionController::class, 'show'])
        ->whereIn('locale', $locales)->name('legislation.localized.index');
    Route::get('/{locale}/legislation/constitution/pdf', [ConstitutionController::class, 'download'])
        ->whereIn('locale', $locales)->name('legislation.localized.pdf');

    foreach (LegalCatalog::cases() as $catalog) {
        $path = '/legislation/'.$catalog->value;
        $name = 'legislation.'.$catalog->value;

        foreach (['index' => ['', 'index'], 'show' => ['/{slug}', 'show'], 'pdf' => ['/{slug}/pdf', 'download']] as $route => [$suffix, $action]) {
            Route::get($path.$suffix, [LegalCatalogController::class, $action])
                ->defaults('catalog', $catalog->value)->name($name.'.'.$route);
            Route::get('/{locale}'.$path.$suffix, [LegalCatalogController::class, $action])
                ->whereIn('locale', $locales)->defaults('catalog', $catalog->value)->name($name.'.localized.'.$route);
        }
    }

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
