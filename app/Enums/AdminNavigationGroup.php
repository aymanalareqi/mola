<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AdminNavigationGroup: string implements HasLabel
{
    case Content = 'content';
    case Legislation = 'legislation';
    case OfficialGazette = 'official_gazette';
    case LegislationLookups = 'legislation_lookups';
    case LegalLibrary = 'legal_library';
    case MediaCenter = 'media_center';
    case ElectronicServices = 'electronic_services';
    case ContactSupport = 'contact_support';
    case Settings = 'settings';
    case UsersRoles = 'users_roles';

    public function getLabel(): string
    {
        return match ($this) {
            self::Content => __('Website Content'),
            self::Legislation => __('Legislation'),
            self::OfficialGazette => __('Official Gazette'),
            self::LegislationLookups => __('Legislation Categories and Authorities'),
            self::LegalLibrary => __('Legal Library'),
            self::MediaCenter => __('Media Center'),
            self::ElectronicServices => __('Electronic Services'),
            self::ContactSupport => __('Contact & Support'),
            self::Settings => __('Settings'),
            self::UsersRoles => __('User & Roles Management'),
        };
    }
}
