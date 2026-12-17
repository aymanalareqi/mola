<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AdminNavigationGroup: string implements HasLabel
{
    case UsersRoles = 'users_roles';

    public function getLabel(): string
    {
        return match ($this) {
            self::UsersRoles => __('User & Roles Management'),
        };
    }
}
