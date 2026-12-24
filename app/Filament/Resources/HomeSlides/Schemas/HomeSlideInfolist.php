<?php

namespace App\Filament\Resources\HomeSlides\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class HomeSlideInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Slide content'))
                ->columnSpan(['lg' => 2])
                ->schema([
                    TextEntry::make('title')->label(__('Title'))->translatable(),
                    TextEntry::make('summary')->label(__('Summary'))->placeholder('—')->translatable(),
                    Grid::make(['md' => 2])->schema([
                        TextEntry::make('action_label')->label(__('Button label'))->translatable(),
                        TextEntry::make('action_url')->label(__('Button URL'))->placeholder('—')
                            ->formatStateUsing(fn (string $state): HtmlString => new HtmlString('<bdi dir="ltr">'.e($state).'</bdi>')),
                    ]),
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
