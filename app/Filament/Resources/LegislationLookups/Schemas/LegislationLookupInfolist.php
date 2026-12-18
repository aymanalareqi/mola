<?php

namespace App\Filament\Resources\LegislationLookups\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LegislationLookupInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Classification information'))->columnSpanFull()->schema([
                TextEntry::make('name')->label(__('Name'))->translatable(),
            ]),
        ]);
    }
}
