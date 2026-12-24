<?php

namespace App\Models;

use App\Enums\LegalCatalog;
use App\Enums\RatificationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

/** @property LegalCatalog|null $catalog */
#[Fillable([
    'slug', 'title', 'summary', 'pdf_path', 'published', 'catalog', 'category_id', 'document_type_id', 'document_number', 'issued_year',
    'issuing_organization_id', 'implemented_law_id',
    'signed_year', 'subject', 'ratification_status',
])]
class LegalDocument extends Model
{
    use HasTranslations;

    public const string CONSTITUTION = 'constitution';

    /** @var list<string> */
    public array $translatable = ['title', 'summary', 'subject'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @return HasMany<LegalSection, $this> */
    public function sections(): HasMany
    {
        return $this->hasMany(LegalSection::class)->orderBy('sort_order')->orderBy('id');
    }

    /** @return BelongsTo<Organization, $this> */
    public function issuingOrganization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'issuing_organization_id');
    }

    /** @return BelongsTo<LegislationCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(LegislationCategory::class);
    }

    /** @return BelongsTo<LegislationDocumentType, $this> */
    public function documentType(): BelongsTo
    {
        return $this->belongsTo(LegislationDocumentType::class);
    }

    /** @return BelongsTo<LegalDocument, $this> */
    public function implementedLaw(): BelongsTo
    {
        return $this->belongsTo(self::class, 'implemented_law_id');
    }

    /** @return BelongsToMany<Organization, $this> */
    public function agreementParties(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class, 'agreement_parties');
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function laws(Builder $query): void
    {
        $this->inCatalog($query, LegalCatalog::Laws);
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function inCatalog(Builder $query, LegalCatalog $catalog): void
    {
        $query->where('catalog', $catalog->value)
            ->where('slug', '!=', self::CONSTITUTION)
            ->whereNotNull($catalog->categoryColumn());
    }

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'catalog' => LegalCatalog::class,
            'issued_year' => 'integer',
            'signed_year' => 'integer',
            'ratification_status' => RatificationStatus::class,
        ];
    }
}
