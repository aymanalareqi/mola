<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MinistryValueIcon: string implements HasLabel
{
    case Shield = 'shield';
    case Scale = 'scale';
    case Medal = 'medal';
    case Case = 'case';

    public const string DIRECTORY = 'content-pages/value-icons';

    public function path(): string
    {
        return self::DIRECTORY.'/'.$this->value.'.svg';
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Shield => __('Shield'),
            self::Scale => __('Scales'),
            self::Medal => __('Medal'),
            self::Case => __('Briefcase'),
        };
    }
}
