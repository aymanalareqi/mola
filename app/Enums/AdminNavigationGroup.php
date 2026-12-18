<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AdminNavigationGroup: string implements HasLabel
{
    case Content = 'content';
    case Legislation = 'legislation';
    case UsersRoles = 'users_roles';

    public function getLabel(): string
    {
        return match ($this) {
            self::Content => __('Content Management'),
            self::Legislation => __('Legislation'),
            self::UsersRoles => __('User & Roles Management'),
        };
    }
}
