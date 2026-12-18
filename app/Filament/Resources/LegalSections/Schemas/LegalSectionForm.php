<?php

namespace App\Filament\Resources\LegalSections\Schemas;

use App\Models\LegalDocument;
use App\Models\LegalSection;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class LegalSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Chapter information'))->columnSpanFull()->columns(2)->schema([
                TextInput::make('number')->label(__('Chapter number'))->required()->integer()->minValue(1)->maxValue(999)
                    ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, ?LegalSection $record, Page $livewire): Unique => $rule
                        ->where('legal_document_id', $record->legal_document_id
                            ?? $livewire->getParentRecord()?->getKey()
                            ?? LegalDocument::query()->where('slug', LegalDocument::CONSTITUTION)->value('id'))),
                TextInput::make('title')->label(__('Title'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
            ]),
        ]);
    }
}
