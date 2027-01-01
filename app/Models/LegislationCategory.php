<?php

namespace App\Models;

use App\Enums\LegalCatalog;
use App\Policies\LegislationCategoryPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read string $name
 * @property LegalCatalog $catalog
 */
#[Fillable(['name', 'catalog'])]
#[UsePolicy(LegislationCategoryPolicy::class)]
class LegislationCategory extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['name'];

    public static function navigationGroups(): Collection
    {
        return static::query()
            ->whereIn('catalog', [LegalCatalog::Agreements, LegalCatalog::Treaties])
            ->orderBy('id')->get()->groupBy('catalog');
    }

    /** @return HasMany<LegalDocument, $this> */
    public function legalDocuments(): HasMany
    {
        return $this->hasMany(LegalDocument::class, 'category_id');
    }

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    protected function casts(): array
    {
        return ['catalog' => LegalCatalog::class];
    }
}
