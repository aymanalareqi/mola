<?php

namespace App\Filament\Resources\Laws\Resources\LawChapters\Pages;

use App\Filament\Resources\Laws\Resources\LawChapters\LawChapterResource;
use App\Filament\Resources\LegalSections\Pages\CreateLegalSection;

class CreateLawChapter extends CreateLegalSection
{
    protected static string $resource = LawChapterResource::class;
}
