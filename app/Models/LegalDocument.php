<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['slug', 'title', 'summary', 'pdf_path', 'is_active', 'law_category_id', 'document_number', 'issued_year', 'issuing_organization_id'])]
class LegalDocument extends Model
{
    use HasTranslations;

    public const string CONSTITUTION = 'constitution';

    public const string LAW_PDF_DIRECTORY = 'laws';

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

    /** @param Builder<self> $query */
    #[Scope]
    protected function laws(Builder $query): void
    {
        $query->where('slug', '!=', self::CONSTITUTION)->whereNotNull('law_category_id');
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'issued_year' => 'integer'];
    }
}
