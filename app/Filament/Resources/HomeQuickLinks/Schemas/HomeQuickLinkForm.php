<?php

namespace App\Filament\Resources\HomeQuickLinks\Schemas;

use enshrined\svgSanitize\Sanitizer;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;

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
                    FileUpload::make('icon_path')
                        ->label(__('Icon'))
                        ->directory('home-quick-links')
                        ->visibility('public')
                        ->acceptedFileTypes(['image/svg+xml'])
                        ->maxSize(256)
                        ->preventFilePathTampering()
                        ->saveUploadedFileUsing(static function (FileUpload $component, TemporaryUploadedFile $file): string {
                            $sanitizer = new Sanitizer;
                            $sanitizer->removeRemoteReferences(true);
                            $contents = $file->get();
                            $svg = is_string($contents) ? $sanitizer->sanitize($contents) : false;

                            if ($svg === false || $svg === '') {
                                throw ValidationException::withMessages([
                                    $component->getStatePath() => __('Upload a valid SVG image.'),
                                ]);
                            }

                            $path = $component->getDirectory().'/'.Str::ulid().'.svg';

                            if (! $component->getDisk()->put($path, $svg, $component->getVisibility())) {
                                throw new RuntimeException('Unable to store the Quick Access icon.');
                            }

                            return $path;
                        })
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
                    Toggle::make('is_active')->label(__('Active'))->default(false),
                ]),
        ]);
    }
}
