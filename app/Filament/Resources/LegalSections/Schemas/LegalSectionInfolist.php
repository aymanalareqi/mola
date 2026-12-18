<?php

namespace App\Filament\Resources\LegalSections\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LegalSectionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Chapter information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('number')->label(__('Chapter number')),
                TextEntry::make('title')->label(__('Title'))->translatable(),
            ]),
        ]);
    }
}
