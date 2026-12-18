<?php

namespace App\Filament\Resources\Laws\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LawInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Law information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('slug')->label(__('Permalink')),
                TextEntry::make('lawCategory.name')->label(__('Law category'))->badge(),
                TextEntry::make('issuingOrganization.name')->label(__('Issuing authority')),
                TextEntry::make('document_number')->label(__('Law number')),
                TextEntry::make('issued_year')->label(__('Issue year')),
                TextEntry::make('summary')->label(__('Summary'))->translatable()->columnSpanFull(),
                TextEntry::make('pdf_path')->label(__('PDF file'))->formatStateUsing(basename(...)),
                IconEntry::make('is_active')->label(__('Published'))->boolean(),
            ]),
        ]);
    }
}
