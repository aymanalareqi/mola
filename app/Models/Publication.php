<?php

namespace App\Models;

use App\Enums\PublicationType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

#[Fillable(['type', 'slug', 'title', 'summary', 'cover_path', 'file_path', 'published_at'])]
class Publication extends Model
{
    use HasTranslations;

    public const string FILE_DIRECTORY = 'publications/files';

    /** @var list<string> */
    public array $translatable = ['title', 'summary'];

    public function getFallbackLocale(): string
    {
        return 'ar';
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
            'type' => PublicationType::class,
            'published_at' => 'immutable_datetime',
        ];
    }
}
