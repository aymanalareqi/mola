<?php

namespace App\Filament\Actions;

use App\Filament\Schemas\AdminPasswordFields;
use App\Models\Admin;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Auth\SessionGuard;

class UpdateProfilePassword
{
    public static function make(): Action
    {
        return Action::make('updateProfilePassword')
            ->label(__('Update Password'))
            ->icon(Heroicon::OutlinedKey)
            ->schema([
                TextInput::make('current_password')
                    ->label(__('Current Password'))
                    ->password()
                    ->revealable(fn (): bool => filament()->arePasswordsRevealable())
                    ->autocomplete('current-password')
                    ->rule('bail')
                    ->string()
                    ->currentPassword(guard: Admin::GUARD)
                    ->required(),
                ...AdminPasswordFields::make(),
            ])
            ->modalWidth(Width::Medium)
            ->successNotificationTitle(__('Password updated successfully'))
            ->action(function (array $data): void {
                $guard = Filament::auth();
                $admin = $guard->user();
                abort_unless($guard instanceof SessionGuard && $admin instanceof Admin, 403);

                $admin->update(['password' => $data['password']]);
                $guard->getSession()->put('password_hash_'.Admin::GUARD, $guard->hashPasswordForCookie($admin->getAuthPassword()));
            });
    }
}
