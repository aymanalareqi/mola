<?php

namespace App\Models;

use App\Support\PublicUrl;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[Fillable(['issue_number', 'slug', 'title', 'description', 'published_on', 'cover_path', 'pdf_path', 'is_active'])]
class GazetteIssue extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'description'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @param Builder<GazetteIssue> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_active', true)->where('published_on', '<', today()->addDay()->toDateString());
    }

    /** @param Builder<GazetteIssue> $query */
    public function scopeLatestPublished(Builder $query): void
    {
        $query->latest('published_on')->latest('id');
    }

    public function publicUrl(): string
    {
        return PublicUrl::route('gazette.show', ['slug' => $this->slug]);
    }

    protected function casts(): array
    {
        return [
            'published_on' => 'immutable_date',
            'is_active' => 'boolean',
        ];
    }
}
