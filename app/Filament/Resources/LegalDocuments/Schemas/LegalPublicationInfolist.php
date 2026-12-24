<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalCatalog;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LegalPublicationInfolist
{
    public static function configure(Schema $schema, LegalCatalog $catalog): Schema
    {
        $isRegulation = $catalog === LegalCatalog::Regulations;

        return $schema->columns(['lg' => 3])->components([
            Section::make($isRegulation ? __('Regulation information') : __('Law information'))->columnSpan(['lg' => 2])->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->translatable()->columnSpanFull(),
                TextEntry::make('document_number')->label($isRegulation ? __('Regulation number') : __('Law number')),
                TextEntry::make('issued_year')->label(__('Issue year')),
                ...($isRegulation ? [
                    TextEntry::make('implementedLaw.title')->label(__('Implemented law'))->placeholder('—'),
                ] : []),
                TextEntry::make('summary')->label(__('Summary'))->translatable()->columnSpanFull(),
            ]),
            Group::make()->schema([
                Section::make(__('Classification information'))->compact()->schema([
                    TextEntry::make($catalog->categoryRelationship().'.name')
                        ->label($isRegulation ? __('Regulation type') : __('Law category'))->badge(),
                    TextEntry::make('issuingOrganization.name')->label(__('Issuing authority')),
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
