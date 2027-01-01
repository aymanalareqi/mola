<?php

namespace App\Models;

use App\Enums\MediaPostStatus;
use App\Support\MediaContent;
use App\Support\PublicUrl;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

/**
 * @property-read CarbonImmutable|null $published_at
 * @property list<string>|null $news_images
 * @property list<array{video_source: string, video_path?: string|null, youtube_id?: string|null}>|null $news_videos
 */
#[Fillable(['type', 'title', 'summary', 'body', 'slug', 'cover_path', 'published_at', 'status', 'event_on', 'news_images', 'news_videos'])]
class MediaPost extends Model
{
    use Concerns\HasSeo;
    use HasTranslations;

    public const string TYPE_NEWS = 'news';

    public const string TYPE_EVENT = 'event';

    public const string TYPE_PRESS_RELEASE = 'press_release';

    public const string TYPE_AWARENESS = 'awareness';

    public const string NEWS_VIDEO_DIRECTORY = 'media/news/videos';

    public const string NEWS_IMAGE_DIRECTORY = 'media/news/images';

    /** @var list<string> */
    public array $translatable = ['title', 'summary', 'body'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @param Builder<MediaPost> $query */
    public function scopeNews(Builder $query): void
    {
        $query->where('type', self::TYPE_NEWS);
    }

    /** @param Builder<MediaPost> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', MediaPostStatus::Published)
            ->where('published_at', '<=', now());
    }

    /** @param Builder<MediaPost> $query */
    public function scopeLatestPublished(Builder $query): void
    {
        $query->latest('published_at')->latest('id');
    }

    /** @param Builder<static> $query */
    public function scopeMatchingTitle(Builder $query, string $search, string $locale): void
    {
        if ($search === '') {
            return;
        }

        $pattern = "%{$search}%";

        $query->where(function (Builder $matches) use ($locale, $pattern): void {
            $matches->whereLike("title->{$locale}", $pattern);

            if ($locale !== 'ar') {
                $matches->orWhere(fn (Builder $fallback) => $fallback
                    ->where(fn (Builder $missing) => $missing->whereNull("title->{$locale}")->orWhere("title->{$locale}", ''))
                    ->whereLike('title->ar', $pattern));
            }
        });
    }

    public function excerpt(int $limit): string
    {
        return $this->summary ?: Str::limit(MediaContent::text($this->body), $limit);
    }

    public function displayDate(): ?CarbonInterface
    {
        return $this->published_at;
    }

    public function publicUrl(): string
    {
        return PublicUrl::route('news.show', ['slug' => $this->slug]);
    }

    protected function casts(): array
    {
        return [
            'status' => MediaPostStatus::class,
            'published_at' => 'immutable_datetime',
            'news_images' => 'array',
            'news_videos' => 'array',
        ];
    }

    public function newsVideoPath(int $index): ?string
    {
        $video = $this->news_videos[$index] ?? [];
        $path = $video['video_path'] ?? null;

        return ($video['video_source'] ?? null) === 'upload'
            && is_string($path)
            && dirname($path) === self::NEWS_VIDEO_DIRECTORY
            && in_array(pathinfo($path, PATHINFO_EXTENSION), ['mp4', 'webm'], true)
            && Storage::disk('local')->exists($path) ? $path : null;
    }
}
