<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RatificationStatus: string implements HasLabel
{
    case Pending = 'pending';
    case Ratified = 'ratified';
    case NotRatified = 'not_ratified';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => __('Pending ratification'),
            self::Ratified => __('Ratified'),
            self::NotRatified => __('Not ratified'),
        };
    }
}
