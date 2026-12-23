<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final class SearchText
{
    /** @param Builder<*> $query */
    public static function whereContains(Builder $query, string $column, string $value, string $boolean = 'and'): void
    {
        $escaped = strtr($value, ['!' => '!!', '%' => '!%', '_' => '!_']);

        // Let the query grammar wrap JSON selectors and bind the pattern separately.
        $query->where($column, 'like', DB::raw("? escape '!'"), $boolean);
        $query->getQuery()->addBinding("%{$escaped}%", 'where');
    }
}
