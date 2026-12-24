<?php

namespace App\Filament\Resources\MinistryOverview\Schemas;

use App\Enums\MinistryPage;
use App\Mason\MinistrySection;
use App\Models\ContentPage;
use Awcodes\Mason\MasonEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MinistryOverviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Page information'))
                ->columnSpan(['lg' => 2])->schema([
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    TextEntry::make('summary')->label(__('Summary'))->placeholder('—')->translatable(),
                ]),
            Section::make(__('Page settings'))->compact()->schema([
                TextEntry::make('slug')->label(__('Ministry page'))
                    ->formatStateUsing(fn (string $state): string => MinistryPage::tryFrom($state)?->getLabel() ?? $state),
                ImageEntry::make('icon_path')->label(__('Page icon'))->visibility('public')->imageSize(40),
                IconEntry::make('published')->label(__('Published'))->boolean(),
            ]),
            Section::make(__('Page content'))->columnSpanFull()->schema([
                MasonEntry::make('content')->hiddenLabel()->bricks(MinistrySection::bricks())
                    ->state(fn (ContentPage $record): array => $record->masonContent())
                    ->previewLayout('mason.entry')->columnSpanFull(),
            ]),
        ]);
    }
}
