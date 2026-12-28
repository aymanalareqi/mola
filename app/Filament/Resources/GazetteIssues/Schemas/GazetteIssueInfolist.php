<?php

namespace App\Filament\Resources\GazetteIssues\Schemas;

use App\Models\GazetteIssue;
use App\Support\MediaContent;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GazetteIssueInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Group::make()->columnSpan(['lg' => 2])->schema([
                Section::make(__('Issue information'))
                    ->columns(2)
                    ->schema([
                        TextEntry::make('issue_number')->label(__('Issue number')),
                        TextEntry::make('slug')->label(__('Slug')),
                        TextEntry::make('title')->label(__('Title'))->translatable()->columnSpanFull(),
                        TextEntry::make('description')->label(__('Description'))->placeholder('—')
                            ->formatStateUsing(fn (string $state) => MediaContent::render($state))
                            ->translatable()->columnSpanFull(),
                    ]),
                Section::make(__('Publication'))
                    ->columns(2)
                    ->schema([
                        TextEntry::make('published_on')->label(__('Publication date'))->date()->placeholder('—'),
                        IconEntry::make('published')->label(__('Published'))->boolean(),
                    ]),
                Section::make(__('Issue pricing'))->columns(2)->schema([
                    TextEntry::make('price')->label(__('Price'))->placeholder('—'),
                    TextEntry::make('currency_code')->label(__('Currency code'))->placeholder('—'),
                ]),
            ]),
            Section::make(__('Issue files'))->compact()->schema([
                ImageEntry::make('cover_path')->label(__('Cover image'))->visibility('public')->imageHeight(160)->placeholder('—'),
                TextEntry::make('pdf_path')->label(__('Issue PDF'))->badge()
                    ->state(fn (GazetteIssue $record): string => $record->downloadablePath() === null ? 'missing' : 'attached')
                    ->formatStateUsing(fn (string $state): string => __($state === 'attached' ? 'PDF attached' : 'No PDF attached'))
                    ->color(fn (string $state): string => $state === 'attached' ? 'success' : 'gray'),
            ]),
        ]);
    }
}
