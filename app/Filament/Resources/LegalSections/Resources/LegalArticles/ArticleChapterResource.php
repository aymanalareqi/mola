<?php

namespace App\Filament\Resources\LegalSections\Resources\LegalArticles;

use App\Models\LegalSection;
use Filament\Resources\Resource;

/** @extends resource<LegalSection> */
class ArticleChapterResource extends Resource
{
    protected static ?string $model = LegalSection::class;

    protected static ?string $slug = 'legal-chapters';

    protected static bool $shouldRegisterNavigation = false;
}
