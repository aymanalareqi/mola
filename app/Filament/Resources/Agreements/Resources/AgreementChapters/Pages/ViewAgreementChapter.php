<?php

namespace App\Filament\Resources\Agreements\Resources\AgreementChapters\Pages;

use App\Filament\Resources\Agreements\Resources\AgreementChapters\AgreementChapterResource;
use App\Filament\Resources\Laws\Resources\LawChapters\Pages\ViewLawChapter;

class ViewAgreementChapter extends ViewLawChapter
{
    protected static string $resource = AgreementChapterResource::class;
}
