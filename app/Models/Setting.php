<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * @property array<array-key, mixed>|string|int|float|bool|null $value
 */
#[Fillable(['key', 'value', 'group'])]
class Setting extends Model
{
    /** @param array<string, mixed> $values */
    public static function saveGroup(string $group, array $values): void
    {
        DB::transaction(function () use ($group, $values): void {
            foreach ($values as $key => $value) {
                static::query()->updateOrCreate(['key' => $key], [
                    'value' => $value,
                    'group' => $group,
                ]);
            }
        }, attempts: 3);
    }

    protected function casts(): array
    {
        return ['value' => 'json'];
    }
}
