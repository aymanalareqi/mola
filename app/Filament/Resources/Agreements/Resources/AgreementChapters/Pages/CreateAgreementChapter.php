<?php

namespace App\Filament\Resources\Agreements\Resources\AgreementChapters\Pages;

use App\Filament\Resources\Agreements\Resources\AgreementChapters\AgreementChapterResource;
use App\Filament\Resources\Laws\Resources\LawChapters\Pages\CreateLawChapter;

class CreateAgreementChapter extends CreateLawChapter
{
    protected static string $resource = AgreementChapterResource::class;
}
