<?php

namespace App\Filament\Schemas;

use Filament\Forms\Components\TextInput;
use Illuminate\Validation\Rules\Password;

class AdminPasswordFields
{
    /** @return list<TextInput> */
    public static function make(): array
    {
        return [
            TextInput::make('password')
                ->label(__('New Password'))
                ->password()
                ->revealable(fn (): bool => filament()->arePasswordsRevealable())
                ->autocomplete('new-password')
                ->rule(Password::default())
                ->maxLength(72)
                ->required(),
            TextInput::make('password_confirmation')
                ->label(__('Confirm New Password'))
                ->password()
                ->revealable(fn (): bool => filament()->arePasswordsRevealable())
                ->autocomplete('new-password')
                ->same('password')
                ->required(),
        ];
    }
}
