<?php

namespace App\Filament\Resources\GazetteIssues\Schemas;

use App\Filament\Forms\Components\AppRichEditor;
use App\Filament\Forms\Components\SeoSection;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class GazetteIssueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Group::make()->columnSpan(['lg' => 2])->schema([
                Section::make(__('Issue information'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('issue_number')->label(__('Issue number'))->maxLength(40)->required(),
                        TextInput::make('slug')->label(__('Slug'))->maxLength(150)
                            ->regex('/\A[\pL\pN]+(?:-[\pL\pN]+)*\z/u')
                            ->required()->unique(ignoreRecord: true),
                        TextInput::make('title')->label(__('Title'))->maxLength(255)
                            ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar'))->columnSpanFull(),
                        AppRichEditor::make('description')->label(__('Description'))->maxLength(5000)->translatable()->columnSpanFull(),
                    ]),
                Section::make(__('Publication'))
                    ->columns(2)
                    ->schema([
                        DatePicker::make('published_on')->label(__('Publication date'))
                            ->required(fn (Get $get): bool => (bool) $get('published')),
                        Toggle::make('published')->label(__('Published'))->default(false)->live(),
                    ]),
                Section::make(__('Issue pricing'))->columns(2)->schema([
                    TextInput::make('price')->label(__('Price'))->numeric()->step(0.01)->minValue(0.01)
                        ->maxValue(9999999999.99)->rule('decimal:0,2')
                        ->required(fn (Get $get): bool => filled($get('currency_code'))),
                    TextInput::make('currency_code')->label(__('Currency code'))->length(3)->regex('/\A[A-Z]{3}\z/')
                        ->dehydrateStateUsing(fn (?string $state): ?string => $state === null ? null : strtoupper($state))
                        ->required(fn (Get $get): bool => filled($get('price'))),
                ]),
            ]),
            Section::make(__('Issue files'))->compact()->schema([
                FileUpload::make('cover_path')->label(__('Cover image'))->directory('gazette/covers')
                    ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->imagePreviewHeight('180')->maxSize(5120)->preventFilePathTampering(),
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
            SeoSection::make(),
        ]);
    }
}
