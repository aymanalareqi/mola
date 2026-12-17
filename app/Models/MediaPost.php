<?php

namespace App\Models;

use App\Enums\MediaPostStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Spatie\Translatable\HasTranslations;

#[Fillable(['type', 'title', 'summary', 'body', 'slug', 'cover_path', 'published_at', 'status'])]
class MediaPost extends Model
{
    use HasTranslations;

    public const string TYPE_NEWS = 'news';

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

    public function publicUrl(): string
    {
        return LaravelLocalization::localizeURL(route('news.show', ['slug' => $this->slug]));
    }

    protected function casts(): array
    {
        return [
            'status' => MediaPostStatus::class,
            'published_at' => 'immutable_datetime',
        ];
    }
}
