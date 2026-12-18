<?php

namespace App\Filament\Resources\AgreementTypes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AgreementTypeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Agreement type information'))->columnSpanFull()->schema([
                TextEntry::make('name')->label(__('Name'))->translatable(),
            ]),
        ]);
    }
}
