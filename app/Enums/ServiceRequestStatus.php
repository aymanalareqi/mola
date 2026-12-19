<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ServiceRequestStatus: string implements HasColor, HasLabel
{
    case Received = 'received';
    case InReview = 'in_review';
    case Completed = 'completed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Received => __('Received'),
            self::InReview => __('In review'),
            self::Completed => __('Completed'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Received => 'warning',
            self::InReview => 'info',
            self::Completed => 'success',
        };
    }
}
