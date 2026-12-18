<?php

namespace App\Filament\Resources\LawCategories\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LawCategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Law category information'))->columnSpanFull()->schema([
                TextEntry::make('name')->label(__('Name'))->translatable(),
            ]),
        ]);
    }
}
