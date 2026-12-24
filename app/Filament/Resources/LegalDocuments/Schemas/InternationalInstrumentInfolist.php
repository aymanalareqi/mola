<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalCatalog;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InternationalInstrumentInfolist
{
    public static function configure(Schema $schema, LegalCatalog $catalog): Schema
    {
        $isTreaty = $catalog === LegalCatalog::Treaties;

        return $schema->columns(['lg' => 3])->components([
            Section::make(__($isTreaty ? 'Treaty information' : 'Agreement information'))->columnSpan(['lg' => 2])->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->columnSpanFull()->translatable(),
                TextEntry::make('document_number')->label(__($isTreaty ? 'Treaty number' : 'Agreement number')),
                TextEntry::make('signed_year')->label(__('Signing year')),
                TextEntry::make('subject')->label(__($isTreaty ? 'Treaty subject' : 'Agreement subject'))->translatable(),
                TextEntry::make('ratification_status')->label(__('Ratification status'))->badge(),
                TextEntry::make('summary')->label(__('Summary'))->translatable()->columnSpanFull(),
            ]),
            Group::make()->schema([
                Section::make(__('Classification information'))->compact()->schema([
                    TextEntry::make($catalog->categoryRelationship().'.name')->label(__($isTreaty ? 'Treaty category' : 'Agreement category'))->badge(),
                    TextEntry::make($catalog->typeRelationship().'.name')->label(__($isTreaty ? 'Treaty type' : 'Agreement type'))->badge(),
                    TextEntry::make('issuingOrganization.name')->label(__('Issuing authority')),
                    TextEntry::make('agreementParties.name')->label(__($isTreaty ? 'Treaty parties' : 'Agreement parties'))->badge(),
                ]),
                Section::make(__('Publication'))->compact()->schema([
                    TextEntry::make('slug')->label(__('Permalink')),
                    IconEntry::make('published')->label(__('Published'))->boolean(),
                    TextEntry::make('pdf_path')->label(__('PDF file'))->formatStateUsing(basename(...))->placeholder(__('No PDF attached')),
                ]),
            ]),
        ]);
    }
}
