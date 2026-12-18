<?php

namespace App\Filament\Resources\LibraryCategories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LibraryCategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Classification information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('name')->label(__('Name'))->translatable(),
                TextEntry::make('key')->label(__('Slug')),
                TextEntry::make('sort_order')->label(__('Sort order')),
            ]),
        ]);
    }
}
