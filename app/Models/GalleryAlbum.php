<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

/** @property-read CarbonImmutable|null $published_at */
#[Fillable(['slug', 'title', 'description', 'cover_path', 'published_at'])]
class GalleryAlbum extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'description'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @return HasMany<GalleryPhoto, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(GalleryPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    /** @param Builder<self> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('published_at', '<=', now());
    }

    protected function casts(): array
    {
        return ['published_at' => 'immutable_datetime'];
    }
}
