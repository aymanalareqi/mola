<?php

namespace App\Filament\Resources\HomeSlides\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HomeSlideInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Slide content'))
                ->columnSpan(['lg' => 2])
                ->columns(2)
                ->schema([
                    TextEntry::make('title')->label(__('Title'))->columnSpanFull()->translatable(),
                    TextEntry::make('summary')->label(__('Summary'))->columnSpanFull()->placeholder('—')->translatable(),
                    TextEntry::make('action_label')->label(__('Button label'))->translatable(),
                    TextEntry::make('action_url')->label(__('Button URL'))->placeholder('—'),
                ]),
            Section::make(__('Slide settings'))
                ->compact()
                ->schema([
                    ImageEntry::make('image_path')->label(__('Image'))->visibility('public')->imageHeight(160),
                    TextEntry::make('sort_order')->label(__('Sort order')),
                    IconEntry::make('published')->label(__('Published'))->boolean(),
                ]),
        ]);
    }
}
