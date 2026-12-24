<?php

namespace App\Filament\Resources\ElectronicServices\Schemas;

use App\Enums\ServiceRequestFieldType;
use App\Models\ElectronicService;
use App\Support\SiteSettings;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ElectronicServiceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(['lg' => 3])->components([
            Section::make(__('Service information'))->columnSpan(['lg' => 2])->schema([
                TextEntry::make('title')->label(__('Title'))->translatable(),
                TextEntry::make('summary')->label(__('Summary'))->translatable()->columnSpanFull(),
                TextEntry::make('description')->label(__('Description'))->translatable()->columnSpanFull(),
            ]),
            Group::make()->schema([
                Section::make(__('Publication'))->compact()->schema([
                    TextEntry::make('sort_order')->label(__('Sort order')),
                    IconEntry::make('published')->label(__('Published'))->boolean(),
                    TextEntry::make('slug')->label(__('Permalink')),
                ]),
                Section::make(__('Service media'))->compact()->schema([
                    ImageEntry::make('icon_path')->label(__('Icon'))->disk('uploads')->visibility('public')->imageSize(56),
                    ImageEntry::make('cover_path')->label(__('Cover image'))->disk('uploads')->visibility('public')->imageHeight(120),
                ]),
            ]),
            Section::make(__('Service request form'))->columnSpanFull()->schema([
                IconEntry::make('accepts_requests')->label(__('Accept requests'))->boolean(),
                RepeatableEntry::make('request_fields')->label(__('Additional request fields'))
                    ->visible(fn (ElectronicService $record): bool => $record->accepts_requests)
                    ->state(fn (ElectronicService $record): array => array_map(
                        fn (array $field): array => [...$field, 'label' => SiteSettings::translation($field['label'])],
                        $record->requestFields(),
                    ))
                    ->placeholder(__('No additional fields'))
                    ->schema([
                        TextEntry::make('label')->label(__('Field label'))->columnSpanFull(),
                        TextEntry::make('type')->label(__('Field type'))
                            ->formatStateUsing(fn (string $state): string => ServiceRequestFieldType::tryFrom($state)?->getLabel() ?? $state),
                        IconEntry::make('required')->label(__('Required field'))->boolean(),
                    ])->columns(2),
            ]),
        ]);
    }
}
