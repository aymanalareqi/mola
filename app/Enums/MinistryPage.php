<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MinistryPage: string implements HasLabel
{
    case Overview = 'ministry-overview';
    case Message = 'minister-message';
    case Biography = 'minister-biography';
    case Mandates = 'ministry-mandates';
    case Organization = 'ministry-organization';
    case Departments = 'ministry-departments';

    public function navigationLabel(): string
    {
        return 'website.navigation.'.match ($this) {
            self::Overview => 'ministry_overview',
            self::Message => 'minister_message',
            self::Biography => 'minister_biography',
            self::Mandates => 'ministry_mandates',
            self::Organization => 'organizational_structure',
            self::Departments => 'sectors_departments',
        };
    }

    public function getLabel(): string
    {
        return __($this->navigationLabel());
    }

    public function path(): string
    {
        return match ($this) {
            self::Overview => '',
            self::Message => '/message',
            self::Biography => '/biography',
            self::Mandates => '/mandates',
            self::Organization => '/organization',
            self::Departments => '/departments',
        };
    }

    /** @return list<string> */
    public static function reservedSlugs(): array
    {
        $slugs = [];
        foreach (self::cases() as $page) {
            $slugs[] = $page->value;
            if ($page->path() !== '') {
                $slugs[] = ltrim($page->path(), '/');
            }
        }

        return $slugs;
    }

    public function routeSuffix(): string
    {
        return $this === self::Overview ? 'index' : ltrim($this->path(), '/');
    }
}
