<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['key', 'name', 'sort_order'])]
class LibraryCategory extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['name'];

    /** @return HasMany<LibraryItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(LibraryItem::class);
    }

    public function getFallbackLocale(): string
    {
        return 'ar';
    }
}
