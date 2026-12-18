<?php

namespace App\Models;

use App\Enums\LegalCatalog;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'slug', 'title', 'summary', 'pdf_path', 'is_active', 'law_category_id', 'document_number', 'issued_year',
    'issuing_organization_id', 'regulation_type_id', 'implemented_law_id',
])]
class LegalDocument extends Model
{
    use HasTranslations;

    public const string CONSTITUTION = 'constitution';

    /** @var list<string> */
    public array $translatable = ['title', 'summary'];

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

    /** @return BelongsTo<LawCategory, $this> */
    public function lawCategory(): BelongsTo
    {
        return $this->belongsTo(LawCategory::class);
    }

    /** @return BelongsTo<RegulationType, $this> */
    public function regulationType(): BelongsTo
    {
        return $this->belongsTo(RegulationType::class);
    }

    /** @return BelongsTo<LegalDocument, $this> */
    public function implementedLaw(): BelongsTo
    {
        return $this->belongsTo(self::class, 'implemented_law_id');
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
        $otherCatalog = $catalog === LegalCatalog::Laws ? LegalCatalog::Regulations : LegalCatalog::Laws;

        $query->where('slug', '!=', self::CONSTITUTION)
            ->whereNotNull($catalog->categoryColumn())->whereNull($otherCatalog->categoryColumn());
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'issued_year' => 'integer'];
    }
}
