<?php

namespace App\Filament\Resources\Agreements\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AgreementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Agreement information'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('slug')->label(__('Permalink')),
                TextEntry::make('agreementCategory.name')->label(__('Agreement category'))->badge(),
                TextEntry::make('agreementType.name')->label(__('Agreement type'))->badge(),
                TextEntry::make('issuingOrganization.name')->label(__('Issuing authority')),
                TextEntry::make('agreementParties.name')->label(__('Agreement parties'))->badge(),
                TextEntry::make('document_number')->label(__('Agreement number')),
                TextEntry::make('signed_year')->label(__('Signing year')),
                TextEntry::make('subject')->label(__('Agreement subject'))->translatable(),
                TextEntry::make('ratification_status')->label(__('Ratification status'))->badge(),
                TextEntry::make('summary')->label(__('Summary'))->translatable()->columnSpanFull(),
                TextEntry::make('pdf_path')->label(__('PDF file'))->formatStateUsing(basename(...)),
                IconEntry::make('is_active')->label(__('Published'))->boolean(),
            ]),
        ]);
    }
}
