<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PublicationType: string implements HasLabel
{
    case Research = 'research';
    case Guides = 'guides';

    public function getLabel(): string
    {
        return match ($this) {
            self::Research => __('Studies and research'),
            self::Guides => __('Legal guides and bulletins'),
        };
    }

    public function publicLabel(): string
    {
        return __("website.publications.{$this->value}");
    }

    public function routeName(): string
    {
        return match ($this) {
            self::Research => 'publications.index',
            self::Guides => 'publications.guides',
        };
    }
}
