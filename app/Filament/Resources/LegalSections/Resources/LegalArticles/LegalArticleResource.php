<?php

namespace App\Filament\Resources\LegalSections\Resources\LegalArticles;

use App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages\CreateLegalArticle;
use App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages\EditLegalArticle;
use App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages\ViewLegalArticle;
use App\Filament\Resources\LegalSections\Schemas\LegalArticleForm;
use App\Filament\Resources\LegalSections\Schemas\LegalArticleInfolist;
use App\Models\LegalArticle;
use Filament\Resources\ParentResourceRegistration;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;

/** @extends resource<LegalArticle> */
class LegalArticleResource extends Resource
{
    protected static ?string $model = LegalArticle::class;

    protected static ?string $slug = 'articles';

    protected static ?string $recordTitleAttribute = 'title';

    protected static bool $shouldRegisterNavigation = false;

    public static function getModelLabel(): string
    {
        return __('Article');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Articles');
    }

    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        return $record instanceof LegalArticle && blank($record->title)
            ? __('Article').' '.$record->number
            : parent::getRecordTitle($record);
    }

    public static function getParentResourceRegistration(): ParentResourceRegistration
    {
        return ArticleChapterResource::asParent(childResource: self::class)
            ->relationship('articles')->inverseRelationship('section');
    }

    public static function form(Schema $schema): Schema
    {
        return LegalArticleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return LegalArticleInfolist::configure($schema);
    }

    public static function getPages(): array
    {
        return [
            'create' => CreateLegalArticle::route('/create'),
            'view' => ViewLegalArticle::route('/{record}'),
            'edit' => EditLegalArticle::route('/{record}/edit'),
        ];
    }
}
