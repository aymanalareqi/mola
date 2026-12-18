<?php

namespace App\Filament\Resources\LibraryCategories\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LibraryCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Classification information'))->columnSpanFull()->columns(2)->schema([
                TextInput::make('name')->label(__('Name'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                TextInput::make('key')->label(__('Slug'))->required()->maxLength(100)
                    ->regex('/\A[\pL\pN]+(?:-[\pL\pN]+)*\z/u')->unique(ignoreRecord: true),
                TextInput::make('sort_order')->label(__('Sort order'))->integer()->minValue(0)->default(0)->required(),
            ]),
        ]);
    }
}
