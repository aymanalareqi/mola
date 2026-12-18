<?php

namespace App\Models;

use App\Enums\LegalCatalog;
use App\Policies\LegislationDocumentTypePolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read string $name
 * @property LegalCatalog $catalog
 */
#[Fillable(['name', 'catalog'])]
#[UsePolicy(LegislationDocumentTypePolicy::class)]
class LegislationDocumentType extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['name'];

    /** @return HasMany<LegalDocument, $this> */
    public function legalDocuments(): HasMany
    {
        return $this->hasMany(LegalDocument::class, 'document_type_id');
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
