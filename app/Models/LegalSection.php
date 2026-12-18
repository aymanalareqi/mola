<?php

namespace App\Models;

use App\Policies\LegalContentPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['number', 'title', 'sort_order'])]
#[UsePolicy(LegalContentPolicy::class)]
class LegalSection extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @return BelongsTo<LegalDocument, $this> */
    public function document(): BelongsTo
    {
        return $this->belongsTo(LegalDocument::class, 'legal_document_id');
    }

    /** @return HasMany<LegalArticle, $this> */
    public function articles(): HasMany
    {
        return $this->hasMany(LegalArticle::class)->orderBy('number')->orderBy('id');
    }
}
