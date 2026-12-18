<?php

namespace App\Filament\Resources\Organizations\Schemas;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrganizationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Issuing authority information'))->columnSpanFull()->schema([
                TextInput::make('name')->label(__('Name'))->maxLength(255)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
            ]),
        ]);
    }
}
