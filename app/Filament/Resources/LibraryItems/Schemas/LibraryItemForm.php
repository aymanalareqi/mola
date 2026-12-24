<?php

namespace App\Filament\Resources\LibraryItems\Schemas;

use App\Models\LibraryCategory;
use App\Models\LibraryItem;
use App\Models\Organization;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LibraryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Reference information'))->columnSpan(['lg' => 2])->columns(2)->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)->columnSpanFull()
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                TextInput::make('slug')->label(__('Slug'))->maxLength(150)->columnSpanFull()
                    ->regex('/\A[\pL\pN]+(?:-[\pL\pN]+)*\z/u')->required()->unique(ignoreRecord: true),
                Select::make('library_category_id')->label(__('Library category'))->relationship('category', 'name')
                    ->getOptionLabelFromRecordUsing(fn (LibraryCategory $record): string => $record->name)
                    ->searchable(['name->ar', 'name->en'])->preload()->required()
                    ->scopedExists(model: LibraryCategory::class, column: 'id'),
                Select::make('organization_id')->label(__('Organization'))->relationship('organization', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Organization $record): string => $record->name)
                    ->searchable(['name->ar', 'name->en'])->scopedExists(model: Organization::class, column: 'id'),
                TextInput::make('author_name')->label(__('Author'))->maxLength(255)->translatable(),
                TextInput::make('subject')->label(__('Subject'))->maxLength(255)->translatable(),
                TextInput::make('publication_year')->label(__('Publication year'))->integer()->minValue(1)->maxValue(9999),
                DateTimePicker::make('published_at')->label(__('Publication date'))->seconds(false)
                    ->helperText(__('Leave the publication date blank to save as a draft.')),
                Textarea::make('summary')->label(__('Summary'))->rows(4)->maxLength(2000)->columnSpanFull()->translatable(),
            ]),
            Section::make(__('Reference files'))->compact()->schema([
                FileUpload::make('cover_path')->label(__('Cover image'))->disk('uploads')->directory('legal-library/covers')
                    ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->imagePreviewHeight('180')->maxSize(5120)->preventFilePathTampering(),
                FileUpload::make('file_path')->label(__('Reference PDF'))->disk('local')->directory(LibraryItem::FILE_DIRECTORY)
                    ->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(20480)
                    ->previewable(false)->fetchFileInformation(false)->preventFilePathTampering()
                    ->getUploadedFileUsing(static fn (string $file): array => [
                        'name' => basename($file),
                        'size' => 0,
                        'type' => 'application/pdf',
                        'url' => null,
                    ]),
            ]),
        ]);
    }
}
