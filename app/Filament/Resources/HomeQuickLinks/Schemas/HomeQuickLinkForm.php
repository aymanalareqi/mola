<?php

namespace App\Filament\Resources\HomeQuickLinks\Schemas;

use App\Filament\Forms\Components\SvgUpload;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class HomeQuickLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Quick link content'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label(__('Title'))
                        ->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    Textarea::make('description')
                        ->label(__('Description'))
                        ->maxLength(500)
                        ->translatable(),
                    SvgUpload::make('icon_path')
                        ->label(__('Icon'))
                        ->directory('home-quick-links')
                        ->preventFilePathTampering()
                        ->required(),
                    TextInput::make('target_url')
                        ->label(__('Destination URL'))
                        ->maxLength(2048)
                        ->rule(Rule::anyOf(['url:http,https', 'regex:~\A/(?!/)[^\s\x5c]*\z~u'])),
                ]),
            Section::make(__('Quick link settings'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('sort_order')
                        ->label(__('Sort order'))
                        ->integer()
                        ->minValue(0)
                        ->maxValue(2147483647)
                        ->default(0)
                        ->required(),
                    Toggle::make('published')->label(__('Published'))->default(false),
                ]),
        ]);
    }
}
