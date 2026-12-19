<?php

namespace App\Models;

use App\Support\PublicUrl;
use Illuminate\Database\Eloquent\Builder;

class PressRelease extends MediaPost
{
    protected $table = 'media_posts';

    protected $attributes = ['type' => self::TYPE_PRESS_RELEASE, 'cover_path' => ''];

    protected static function booted(): void
    {
        static::addGlobalScope('press_release', fn (Builder $query): Builder => $query->where('type', self::TYPE_PRESS_RELEASE));

        static::creating(function (PressRelease $release): void {
            $release->type = self::TYPE_PRESS_RELEASE;
        });
    }

    public function publicUrl(): string
    {
        return PublicUrl::route('press-releases.show', ['slug' => $this->slug]);
    }
}
