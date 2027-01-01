<?php

namespace App\Models;

use App\Support\MediaContent;
use App\Support\PublicUrl;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

#[Fillable(['issue_number', 'slug', 'title', 'description', 'published_on', 'cover_path', 'pdf_path', 'published', 'price', 'currency_code'])]
class GazetteIssue extends Model
{
    use Concerns\HasSeo;
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'description'];

    public function save(array $options = []): bool
    {
        // Search visible words across inline formatting, including records seeded without events.
        if ($this->isDirty('description')) {
            $this->attributes['description_text'] = $this->asJson(array_map(
                MediaContent::text(...), $this->getTranslations('description'),
            ));
        }

        return parent::save($options);
    }

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @param Builder<GazetteIssue> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('published', true)->where('published_on', '<', today()->addDay()->toDateString());
    }

    /** @param Builder<GazetteIssue> $query */
    public function scopeLatestPublished(Builder $query): void
    {
        $query->latest('published_on')->latest('id');
    }

    public function publicUrl(): string
    {
        return PublicUrl::route('gazette.index', ['issue' => $this->slug]);
    }

    /** @return HasMany<GazettePurchase, $this> */
    public function purchases(): HasMany
    {
        return $this->hasMany(GazettePurchase::class);
    }

    public function downloadablePath(): ?string
    {
        $path = $this->pdf_path;

        return is_string($path) && dirname($path) === 'gazette/issues'
            && strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'pdf'
            && Storage::disk('local')->exists($path) ? $path : null;
    }

    public function canBePurchased(): bool
    {
        return $this->price > 0 && is_string($this->currency_code)
            && preg_match('/\A[A-Z]{3}\z/', $this->currency_code) === 1
            && $this->downloadablePath() !== null;
    }

    protected function casts(): array
    {
        return [
            'published_on' => 'immutable_date',
            'published' => 'boolean',
            'price' => 'decimal:2',
        ];
    }
}
