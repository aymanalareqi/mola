<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ContactSubject: string implements HasLabel
{
    case Inquiry = 'inquiry';
    case Suggestion = 'suggestion';
    case Complaint = 'complaint';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::Inquiry => __('General inquiry'),
            self::Suggestion => __('Suggestion'),
            self::Complaint => __('Complaint'),
            self::Other => __('Other'),
        };
    }
}
