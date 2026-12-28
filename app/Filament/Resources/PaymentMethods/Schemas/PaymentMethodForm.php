<?php

namespace App\Filament\Resources\PaymentMethods\Schemas;

use App\Filament\Forms\Components\AppRichEditor;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PaymentMethodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('Payment method'))->columns(2)->columnSpanFull()->schema([
                TextInput::make('name')->label(__('Name'))->maxLength(120)
                    ->translatable(configure: fn (Field $field, string $locale) => $field->required($locale === 'ar')),
                TextInput::make('code')->label(__('Code'))->required()->maxLength(60)
                    ->regex('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/')->unique(ignoreRecord: true),
                Toggle::make('published')->label(__('Published'))->default(false)->live(),
                TextInput::make('sort_order')->label(__('Sort order'))->integer()->minValue(0)->maxValue(2147483647)->default(0)->required(),
                AppRichEditor::make('instructions')->basic()->label(__('Transfer instructions'))->maxLength(2000)
                    ->helperText(__('These instructions are displayed to buyers at checkout.'))
                    ->translatable(configure: fn (Field $field, string $locale) => $field
                        ->required(fn (Get $get): bool => $locale === 'ar' && (bool) $get('published')))
                    ->columnSpanFull(),
            ]),
        ]);
    }
}
