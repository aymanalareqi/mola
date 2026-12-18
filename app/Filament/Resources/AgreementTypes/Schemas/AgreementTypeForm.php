<?php

namespace App\Filament\Resources\AgreementTypes\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AgreementTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Agreement type information'))->columnSpanFull()->schema([
                TextInput::make('name')->label(__('Name'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
            ]),
        ]);
    }
}
