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
        $isDecision = $catalog === LegalCatalog::Decisions;

        return $schema->columns(['lg' => 3])->components([
            Section::make($catalog->informationLabel())->columnSpan(['lg' => 2])->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->translatable()->columnSpanFull(),
                TextEntry::make('document_number')->label($catalog->numberLabel()),
                $isDecision
                    ? TextEntry::make('issued_on')->label(__('Issue date'))->date('Y-m-d')
                    : TextEntry::make('issued_year')->label(__('Issue year')),
                ...($isRegulation ? [
                    TextEntry::make('implementedLaw.title')->label(__('Implemented law'))->placeholder('—'),
                ] : []),
                TextEntry::make('summary')->label(__('Summary'))->translatable()->columnSpanFull(),
                ...($isDecision ? [
                    TextEntry::make('decision_text')->label(__('Decision text'))->translatable()->columnSpanFull(),
                    TextEntry::make('source_url')->label(__('Official source'))->placeholder('—')->extraAttributes(['dir' => 'ltr'])->columnSpanFull(),
                ] : []),
            ]),
            Group::make()->schema([
                Section::make(__('Classification information'))->compact()->schema([
                    TextEntry::make($catalog->categoryRelationship().'.name')
                        ->label($catalog->categoryLabel())->badge(),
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
