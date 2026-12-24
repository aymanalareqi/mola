<?php

namespace App\Filament\Resources\HomeSlides\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class HomeSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Slide content'))
                ->columnSpan(['lg' => 2])
                ->schema([
                    TextInput::make('title')
                        ->label(__('Title'))
                        ->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    Textarea::make('summary')
                        ->label(__('Summary'))
                        ->rows(4)
                        ->maxLength(2000)
                        ->translatable(),
                    Grid::make(['md' => 2])->schema([
                        TextInput::make('action_label')
                            ->label(__('Button label'))
                            ->maxLength(120)
                            ->translatable(),
                        TextInput::make('action_url')
                            ->label(__('Button URL'))
                            ->extraInputAttributes(['dir' => 'ltr'])
                            ->maxLength(2048)
                            ->rule(Rule::anyOf(['url:http,https', 'regex:~\A/(?!/)[^\s\x5c]*\z~u'])),
                    ]),
                ]),
            Section::make(__('Slide settings'))
                ->compact()
                ->schema([
                    FileUpload::make('image_path')
                        ->label(__('Image'))
                        ->directory('home-slides')
                        ->visibility('public')
                        ->image()
                        ->imagePreviewHeight('160')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(5120)
                        ->preventFilePathTampering()
                        ->required(),
                    TextInput::make('sort_order')
                        ->label(__('Sort order'))
                        ->integer()
                        ->minValue(0)
                        ->maxValue(2147483647)
                        ->default(0)
                        ->required(),
                    Toggle::make('published')
                        ->label(__('Published'))
                        ->default(false),
                ]),
        ]);
    }
}
