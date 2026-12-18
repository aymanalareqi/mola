<?php

namespace App\Filament\Resources\RegulationTypes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RegulationTypeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Regulation type information'))->columnSpanFull()->schema([
                TextEntry::make('name')->label(__('Name'))->translatable(),
            ]),
        ]);
    }
}
