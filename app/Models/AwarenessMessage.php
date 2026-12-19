<?php

namespace App\Models;

use App\Support\PublicUrl;
use Illuminate\Database\Eloquent\Builder;

class AwarenessMessage extends MediaPost
{
    protected $table = 'media_posts';

    protected $attributes = ['type' => self::TYPE_AWARENESS];

    protected static function booted(): void
    {
        static::addGlobalScope('awareness', fn (Builder $query): Builder => $query->where('type', self::TYPE_AWARENESS));

        static::creating(function (AwarenessMessage $message): void {
            $message->type = self::TYPE_AWARENESS;
        });
    }

    public function publicUrl(): string
    {
        return PublicUrl::route('awareness.show', ['slug' => $this->slug]);
    }
}
