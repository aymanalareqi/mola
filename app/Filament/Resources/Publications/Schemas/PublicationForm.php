<?php

namespace App\Filament\Resources\Publications\Schemas;

use App\Enums\PublicationType;
use App\Models\Publication;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PublicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Publication information'))->columnSpanFull()->columns(2)->schema([
                Select::make('type')->label(__('Publication type'))->options(PublicationType::class)
                    ->enum(PublicationType::class)->required(),
                TextInput::make('slug')->label(__('Slug'))->maxLength(150)
                    ->regex('/\A[\pL\pN]+(?:-[\pL\pN]+)*\z/u')->required()->unique(ignoreRecord: true),
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                Textarea::make('summary')->label(__('Summary'))->maxLength(2000)->translatable(),
                FileUpload::make('cover_path')->label(__('Cover image'))->disk('uploads')->directory('publications/covers')
                    ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120)->preventFilePathTampering(),
                FileUpload::make('file_path')->label(__('Publication PDF'))->disk('local')->directory(Publication::FILE_DIRECTORY)
                    ->visibility('private')->acceptedFileTypes(['application/pdf'])->maxSize(20480)
                    ->previewable(false)->fetchFileInformation(false)->preventFilePathTampering()
                    ->getUploadedFileUsing(static fn (string $file): array => [
                        'name' => basename($file),
                        'size' => 0,
                        'type' => 'application/pdf',
                        'url' => null,
                    ]),
            ]),
            Section::make(__('Publication date'))->columnSpanFull()->schema([
                DateTimePicker::make('published_at')->label(__('Publication date'))->seconds(false)
                    ->helperText(__('Leave the publication date blank to save as a draft.')),
            ]),
        ]);
    }
}
