<?php

namespace App\Models;

use App\Enums\MediaPostStatus;
use App\Support\YouTube;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

/** @property-read CarbonImmutable|null $published_at */
#[Fillable(['slug', 'title', 'description', 'thumbnail_path', 'video_path', 'youtube_id', 'status', 'published_at'])]
class GalleryVideo extends Model
{
    use Concerns\HasSeo;
    use HasTranslations;

    public const string FILE_DIRECTORY = 'media/videos/files';

    /** @var list<string> */
    public array $translatable = ['title', 'description'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @param Builder<self> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', MediaPostStatus::Published)->where('published_at', '<=', now());
    }

    public function youtubeEmbedUrl(): ?string
    {
        return YouTube::embedUrl($this->youtube_id);
    }

    public function localVideoPath(): ?string
    {
        $path = $this->video_path;

        return is_string($path) && dirname($path) === self::FILE_DIRECTORY
            && in_array(pathinfo($path, PATHINFO_EXTENSION), ['mp4', 'webm'], true)
            && Storage::disk('local')->exists($path) ? $path : null;
    }

    protected function casts(): array
    {
        return ['status' => MediaPostStatus::class, 'published_at' => 'immutable_datetime'];
    }
}
