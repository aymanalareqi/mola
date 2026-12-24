<?php

namespace App\Filament\Resources\LegalSections\Schemas;

use App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages\CreateLegalArticle;
use App\Filament\Resources\LegalSections\Resources\LegalArticles\Pages\EditLegalArticle;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class LegalArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Article information'))->columnSpanFull()->columns(2)->schema([
                TextInput::make('number')->label(__('Article number'))->required()->integer()->minValue(1)->maxValue(9999)
                    ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, CreateLegalArticle|EditLegalArticle $livewire): Unique => $rule
                        ->where('legal_section_id', $livewire->getArticleChapter()->getKey())),
                TextInput::make('title')->label(__('Title'))->maxLength(255)->translatable(),
                Textarea::make('body')->label(__('Article body'))->rows(14)->columnSpanFull()
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
            ]),
        ]);
    }
}
