<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ServiceRequestFieldType: string implements HasLabel
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Pdf = 'pdf';

    public function getLabel(): string
    {
        return match ($this) {
            self::Text => __('Short text'),
            self::Textarea => __('Long text'),
            self::Pdf => __('PDF attachment'),
        };
    }
}
