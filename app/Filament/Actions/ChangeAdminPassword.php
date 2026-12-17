<?php

namespace App\Filament\Actions;

use App\Filament\Schemas\AdminPasswordFields;
use App\Models\Admin;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class ChangeAdminPassword
{
    public static function make(): Action
    {
        return Action::make('changePassword')
            ->label(__('Change Password'))
            ->icon(Heroicon::OutlinedKey)
            ->authorize(fn (Admin $record): bool => Gate::forUser(Filament::auth()->user())->allows('changePassword', $record))
            ->schema(AdminPasswordFields::make())
            ->modalWidth(Width::Medium)
            ->successNotificationTitle(__('Password changed successfully'))
            ->action(function (Admin $record, array $data): void {
                Gate::forUser(Filament::auth()->user())->authorize('changePassword', $record);

                $record->fill(['password' => $data['password']]);
                $record->setRememberToken(Str::random(60));
                $record->save();
            });
    }
}
