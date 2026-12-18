<?php

namespace App\Filament\Resources\Treaties\Resources\TreatyChapters\Pages;

use App\Filament\Resources\Laws\Resources\LawChapters\Pages\CreateLawChapter;
use App\Filament\Resources\Treaties\Resources\TreatyChapters\TreatyChapterResource;

class CreateTreatyChapter extends CreateLawChapter
{
    protected static string $resource = TreatyChapterResource::class;
}
