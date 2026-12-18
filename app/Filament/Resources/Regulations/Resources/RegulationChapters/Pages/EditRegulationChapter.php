<?php

namespace App\Filament\Resources\Regulations\Resources\RegulationChapters\Pages;

use App\Filament\Resources\Laws\Resources\LawChapters\Pages\EditLawChapter;
use App\Filament\Resources\Regulations\Resources\RegulationChapters\RegulationChapterResource;

class EditRegulationChapter extends EditLawChapter
{
    protected static string $resource = RegulationChapterResource::class;
}
