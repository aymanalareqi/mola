<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalCatalog;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InternationalInstrumentInfolist
{
    public static function configure(Schema $schema, LegalCatalog $catalog): Schema
    {
        $isTreaty = $catalog === LegalCatalog::Treaties;

        return $schema->components([
            Section::make(__($isTreaty ? 'Treaty information' : 'Agreement information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('slug')->label(__('Permalink')),
                TextEntry::make($catalog->categoryRelationship().'.name')->label(__($isTreaty ? 'Treaty category' : 'Agreement category'))->badge(),
                TextEntry::make($catalog->typeRelationship().'.name')->label(__($isTreaty ? 'Treaty type' : 'Agreement type'))->badge(),
                TextEntry::make('issuingOrganization.name')->label(__('Issuing authority')),
                TextEntry::make('agreementParties.name')->label(__($isTreaty ? 'Treaty parties' : 'Agreement parties'))->badge(),
                TextEntry::make('document_number')->label(__($isTreaty ? 'Treaty number' : 'Agreement number')),
                TextEntry::make('signed_year')->label(__('Signing year')),
                TextEntry::make('subject')->label(__($isTreaty ? 'Treaty subject' : 'Agreement subject'))->translatable(),
                TextEntry::make('ratification_status')->label(__('Ratification status'))->badge(),
                TextEntry::make('summary')->label(__('Summary'))->translatable()->columnSpanFull(),
                TextEntry::make('pdf_path')->label(__('PDF file'))->formatStateUsing(basename(...)),
                IconEntry::make('is_active')->label(__('Published'))->boolean(),
            ]),
        ]);
    }
}
