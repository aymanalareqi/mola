<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['name'])]
class Organization extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['name'];

    /** @return HasMany<LegalDocument, $this> */
    public function legalDocuments(): HasMany
    {
        return $this->hasMany(LegalDocument::class, 'issuing_organization_id');
    }

    public function getFallbackLocale(): string
    {
        return 'ar';
    }
}
