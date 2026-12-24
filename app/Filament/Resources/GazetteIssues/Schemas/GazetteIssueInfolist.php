<?php

namespace App\Filament\Resources\GazetteIssues\Schemas;

use App\Models\GazetteIssue;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GazetteIssueInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Issue information'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextEntry::make('issue_number')->label(__('Issue number')),
                    TextEntry::make('slug')->label(__('Slug')),
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    TextEntry::make('description')->label(__('Description'))->placeholder('—')->translatable(),
                    ImageEntry::make('cover_path')->label(__('Cover image'))->visibility('public')->placeholder('—'),
                    IconEntry::make('pdf_path')->label(__('Issue PDF'))->state(fn (GazetteIssue $record): bool => filled($record->pdf_path))->boolean(),
                ]),
            Section::make(__('Publication'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextEntry::make('published_on')->label(__('Publication date'))->date()->placeholder('—'),
                    IconEntry::make('published')->label(__('Published'))->boolean(),
                ]),
            Section::make(__('Issue pricing'))->columnSpanFull()->columns(2)->schema([
                TextEntry::make('price')->label(__('Price'))->placeholder('—'),
                TextEntry::make('currency_code')->label(__('Currency code'))->placeholder('—'),
            ]),
        ]);
    }
}
