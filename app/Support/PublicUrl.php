<?php

namespace App\Support;

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class PublicUrl
{
    /** @param array<string, string|int> $parameters */
    public static function route(string $name, array $parameters = []): string
    {
        $url = route($name, $parameters);

        return app()->getLocale() === 'ar' ? $url : LaravelLocalization::localizeURL($url);
    }
}
