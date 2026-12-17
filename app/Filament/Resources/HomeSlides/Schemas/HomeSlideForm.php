<?php

namespace App\Filament\Resources\HomeSlides\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class HomeSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Slide content'))
                ->columnSpanFull()
                ->schema([
                    TextInput::make('title')
                        ->label(__('Title'))
                        ->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    Textarea::make('summary')
                        ->label(__('Summary'))
                        ->maxLength(2000)
                        ->translatable(),
                    FileUpload::make('image_path')
                        ->label(__('Image'))
                        ->disk('public')
                        ->directory('home-slides')
                        ->visibility('public')
                        ->image()
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(5120)
                        ->preventFilePathTampering()
                        ->required(),
                    TextInput::make('action_label')
                        ->label(__('Button label'))
                        ->maxLength(120)
                        ->translatable(),
                    TextInput::make('action_url')
                        ->label(__('Button URL'))
                        ->maxLength(2048)
                        ->rule(Rule::anyOf(['url:http,https', 'regex:~\A/(?!/)[^\s\x5c]*\z~u'])),
                ]),
            Section::make(__('Slide settings'))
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
                    Toggle::make('is_active')
                        ->label(__('Active'))
                        ->default(false),
                ]),
        ]);
    }
}
