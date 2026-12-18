<?php

namespace App\Filament\Resources\Regulations\Resources\RegulationChapters\Pages;

use App\Filament\Resources\Laws\Resources\LawChapters\Pages\CreateLawChapter;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\RegulationChapterResource;

class CreateRegulationChapter extends CreateLawChapter
{
    protected static string $resource = RegulationChapterResource::class;
}
