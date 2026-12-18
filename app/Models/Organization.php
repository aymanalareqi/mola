<?php

namespace App\Models;

use App\Enums\LegalCatalog;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

    /** @return BelongsToMany<LegalDocument, $this> */
    public function documentsAsParty(): BelongsToMany
    {
        return $this->belongsToMany(LegalDocument::class, 'agreement_parties');
    }

    /** @return BelongsToMany<LegalDocument, $this> */
    public function agreements(): BelongsToMany
    {
        return $this->documentsAsParty()->inCatalog(LegalCatalog::Agreements);
    }

    /** @return BelongsToMany<LegalDocument, $this> */
    public function treaties(): BelongsToMany
    {
        return $this->documentsAsParty()->inCatalog(LegalCatalog::Treaties);
    }

    public function getFallbackLocale(): string
    {
        return 'ar';
    }
}
