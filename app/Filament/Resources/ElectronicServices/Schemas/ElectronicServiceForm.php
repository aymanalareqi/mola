<?php

namespace App\Filament\Resources\ElectronicServices\Schemas;

use App\Enums\ServiceRequestFieldType;
use App\Filament\Forms\Components\SvgUpload;
use App\Models\ElectronicService;
use App\Support\SiteSettings;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class ElectronicServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Service information'))->columnSpan(['lg' => 2])->schema([
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                Textarea::make('summary')->label(__('Summary'))->rows(2)->maxLength(500)->columnSpanFull()->translatable(),
                Textarea::make('description')->label(__('Description'))->rows(5)->maxLength(8000)->columnSpanFull()->translatable(),
            ]),
            Group::make()->schema([
                Section::make(__('Publication'))->compact()->schema([
                    TextInput::make('sort_order')->label(__('Sort order'))->integer()->minValue(0)->maxValue(2147483647)->default(0)->required(),
                    Toggle::make('published')->label(__('Published'))->default(false),
                    TextInput::make('slug')->label(__('Permalink'))->required()->maxLength(150)
                        ->regex('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/')->unique(ignoreRecord: true)
                        ->disabled(fn (?ElectronicService $record): bool => $record?->isConsultation() ?? false),
                ]),
                Section::make(__('Service media'))->compact()->schema([
                    SvgUpload::make('icon_path')->label(__('Icon'))->disk('uploads')->directory('electronic-services/icons')
                        ->helperText(__('Upload the SVG icon by itself. The website adds the background automatically.'))
                        ->preventFilePathTampering(),
                    FileUpload::make('cover_path')->label(__('Cover image'))->disk('uploads')->directory('electronic-services/covers')
                        ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->imagePreviewHeight('160')->maxSize(5120)->preventFilePathTampering(),
                ]),
            ]),
            Section::make(__('Service request form'))->columnSpanFull()->schema([
                Toggle::make('accepts_requests')->label(__('Accept requests'))->live()->default(false),
                Repeater::make('request_fields')->label(__('Additional request fields'))
                    ->visible(fn (Get $get): bool => (bool) $get('accepts_requests'))
                    ->schema([
                        TextInput::make('label')->label(__('Field label'))->maxLength(120)
                            ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar'))
                            ->columnSpanFull(),
                        Select::make('type')->label(__('Field type'))->options(ServiceRequestFieldType::class)
                            ->rule(Rule::enum(ServiceRequestFieldType::class))->default(ServiceRequestFieldType::Text->value)->required(),
                        Toggle::make('required')->label(__('Required field'))->default(false),
                    ])
                    ->columns(2)->defaultItems(0)->maxItems(12)->collapsible()
                    ->itemLabel(fn (array $state): string => SiteSettings::translation($state['label'] ?? []) ?: __('Field label')),
            ]),
        ]);
    }
}
