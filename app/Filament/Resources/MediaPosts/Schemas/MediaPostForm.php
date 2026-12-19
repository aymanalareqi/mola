<?php

namespace App\Filament\Resources\MediaPosts\Schemas;

use App\Enums\MediaPostStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class MediaPostForm
{
    public static function configure(Schema $schema, bool $event = false, bool $press = false): Schema
    {
        return $schema->components([
            Section::make(__($press ? 'Press release content' : ($event ? 'Event content' : 'News content')))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    TextInput::make('title')->label(__('Title'))->maxLength(255)
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                    TextInput::make('slug')->label(__('Slug'))->maxLength(150)
                        ->regex('/\A[\pL\pN]+(?:-[\pL\pN]+)*\z/u')
                        ->required()->unique(ignoreRecord: true),
                    Textarea::make('summary')->label(__('Summary'))->maxLength(2000)->translatable(),
                    ...($press ? [] : [FileUpload::make('cover_path')->label(__('Image'))->directory($event ? 'events' : 'news')
                        ->visibility('public')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(5120)->preventFilePathTampering()->required()]),
                    ...($event ? [DatePicker::make('event_on')->label(__('Event date'))] : []),
                    Textarea::make('body')->label(__($event ? 'Event details' : 'Article body'))->rows(10)->columnSpanFull()
                        ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                ]),
            Section::make(__('Publication'))
                ->columnSpanFull()
                ->columns(2)
                ->schema([
                    Select::make('status')->label(__('Status'))->options(MediaPostStatus::class)
                        ->rule(Rule::enum(MediaPostStatus::class))->default(MediaPostStatus::Draft->value)->required()->live(),
                    DateTimePicker::make('published_at')->label(__('Publication date'))->seconds(false)
                        ->required(fn (Get $get): bool => in_array($get('status'), [MediaPostStatus::Published, MediaPostStatus::Published->value], true)),
                ]),
        ]);
    }
}
