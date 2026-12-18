<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

#[Fillable([
    'library_category_id', 'organization_id', 'slug', 'title', 'summary',
    'author_name', 'subject', 'publication_year', 'cover_path', 'file_path', 'published_at',
])]
class LibraryItem extends Model
{
    use HasTranslations;

    public const string FILE_DIRECTORY = 'legal-library/files';

    /** @var list<string> */
    public array $translatable = ['title', 'summary', 'author_name', 'subject'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @return BelongsTo<LibraryCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(LibraryCategory::class, 'library_category_id');
    }

    /** @return BelongsTo<Organization, $this> */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published_at', '<=', now());
    }

    public function downloadablePath(): ?string
    {
        $path = $this->file_path;

        return is_string($path) && dirname($path) === self::FILE_DIRECTORY && Storage::disk('local')->exists($path)
            ? $path
            : null;
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'immutable_datetime',
            'publication_year' => 'integer',
        ];
    }
}
