<?php

namespace App\Filament\Resources\GazetteIssues\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class GazetteIssueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Issue information'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('issue_number')->label(__('Issue number'))->maxLength(40)->required(),
                    TextInput::make('slug')->label(__('Slug'))->maxLength(150)
                        ->regex('/\A[\pL\pN]+(?:-[\pL\pN]+)*\z/u')
                        ->required()->unique(ignoreRecord: true),
                    TextInput::make('title')->label(__('Title'))->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    Textarea::make('description')->label(__('Description'))->maxLength(5000)->translatable(),
                    FileUpload::make('cover_path')->label(__('Cover image'))->directory('gazette/covers')
                        ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(5120)->preventFilePathTampering(),
                    FileUpload::make('pdf_path')->label(__('Issue PDF'))->disk('local')->directory('gazette/issues')
                        ->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(20480)
                        ->previewable(false)->fetchFileInformation(false)->preventFilePathTampering()
                        ->getUploadedFileUsing(static fn (string $file): array => [
                            'name' => basename($file),
                            'size' => 0,
                            'type' => 'application/pdf',
                            'url' => null,
                        ]),
                ]),
            Section::make(__('Publication'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    DatePicker::make('published_on')->label(__('Publication date'))
                        ->required(fn (Get $get): bool => (bool) $get('is_active')),
                    Toggle::make('is_active')->label(__('Active'))->default(false)->live(),
                ]),
        ]);
    }
}
