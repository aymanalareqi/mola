<?php

namespace App\Filament\Resources\Admins\Schemas;

use App\Filament\Resources\Roles\RoleResource;
use App\Models\Admin;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdminInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Admin Information'))
                    ->schema([
                        TextEntry::make('name')->label(__('Name')),
                        TextEntry::make('user_name')->label(__('Username'))->placeholder('—'),
                        TextEntry::make('email')->label(__('Email address')),
                        TextEntry::make('roles.name')
                            ->label(__('Roles'))
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => RoleResource::getRoleLabel($state)),
                        IconEntry::make('authenticator_enabled')
                            ->label(__('Authenticator app enabled'))
                            ->state(fn (Admin $record): bool => filled($record->getAppAuthenticationSecret()))
                            ->boolean(),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
