<?php

namespace App\Models;

use App\Enums\MediaPostStatus;
use App\Support\PublicUrl;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

/** @property-read CarbonImmutable|null $published_at */
#[Fillable(['type', 'title', 'summary', 'body', 'slug', 'cover_path', 'published_at', 'status', 'event_on'])]
class MediaPost extends Model
{
    use HasTranslations;

    public const string TYPE_NEWS = 'news';

    public const string TYPE_EVENT = 'event';

    public const string TYPE_PRESS_RELEASE = 'press_release';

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
        ];
    }
}
