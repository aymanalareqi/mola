<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['slug', 'title', 'summary', 'pdf_path', 'is_active'])]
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

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
