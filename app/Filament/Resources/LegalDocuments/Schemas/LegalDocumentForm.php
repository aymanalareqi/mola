<?php

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Filament\Forms\Components\SeoSection;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LegalDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Document information'))
                ->columnSpan(['lg' => 2])->schema([
                    TextInput::make('title')->label(__('Title'))->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    Textarea::make('summary')->label(__('Summary'))->rows(4)->maxLength(1000)->translatable(),
                ]),
            Section::make(__('Publication'))->compact()->schema([
                Toggle::make('published')->label(__('Published'))->default(false),
                FileUpload::make('pdf_path')->label(__('PDF file'))->disk('local')->directory('legal-documents')
                    ->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(20480)
                    ->preventFilePathTampering(),
            ]),
            SeoSection::make(),
        ]);
    }
}
