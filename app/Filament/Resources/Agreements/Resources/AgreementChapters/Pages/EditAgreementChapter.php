<?php

namespace App\Filament\Resources\Agreements\Resources\AgreementChapters\Pages;

use App\Filament\Resources\Agreements\Resources\AgreementChapters\AgreementChapterResource;
use App\Filament\Resources\Laws\Resources\LawChapters\Pages\EditLawChapter;

class EditAgreementChapter extends EditLawChapter
{
    protected static string $resource = AgreementChapterResource::class;
}
