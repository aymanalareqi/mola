<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final class SearchText
{
    /** @param Builder<*> $query */
    public static function orWhereTranslated(Builder $query, string $field, string $locale, string $value): void
    {
        $localized = "{$field}->{$locale}";
        self::whereContains($query, $localized, $value, 'or');

        if ($locale !== 'ar') {
            $query->orWhere(function (Builder $fallback) use ($localized, $field, $value): void {
                $fallback->where(fn (Builder $missing) => $missing->whereNull($localized)->orWhere($localized, ''));
                self::whereContains($fallback, "{$field}->ar", $value);
            });
        }
    }

    /** @param Builder<*> $query */
    public static function whereContains(Builder $query, string $column, string $value, string $boolean = 'and'): void
    {
        $escaped = strtr($value, ['!' => '!!', '%' => '!%', '_' => '!_']);

        // Let the query grammar wrap JSON selectors and bind the pattern separately.
        $query->where($column, 'like', DB::raw("? escape '!'"), $boolean);
        $query->getQuery()->addBinding("%{$escaped}%", 'where');
    }
}
