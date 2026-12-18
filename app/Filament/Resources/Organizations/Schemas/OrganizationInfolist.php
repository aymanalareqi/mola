<?php

namespace App\Filament\Resources\Organizations\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrganizationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Issuing authority information'))->columnSpanFull()->schema([
                TextEntry::make('name')->label(__('Name'))->translatable(),
            ]),
        ]);
    }
}
