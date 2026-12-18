<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AdminNavigationGroup: string implements HasLabel
{
    case Content = 'content';
    case Legislation = 'legislation';
    case OfficialGazette = 'official_gazette';
    case LegislationLookups = 'legislation_lookups';
    case UsersRoles = 'users_roles';

    public function getLabel(): string
    {
        return match ($this) {
            self::Content => __('Website Content'),
            self::Legislation => __('Legislation'),
            self::OfficialGazette => __('Official Gazette'),
            self::LegislationLookups => __('Legislation Categories and Authorities'),
            self::UsersRoles => __('User & Roles Management'),
        };
    }
}
