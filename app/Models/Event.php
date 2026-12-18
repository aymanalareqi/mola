<?php

namespace App\Models;

use App\Support\PublicUrl;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

/** @property-read CarbonImmutable|null $event_on */
class Event extends MediaPost
{
    protected $table = 'media_posts';

    protected $attributes = ['type' => self::TYPE_EVENT];

    protected static function booted(): void
    {
        static::addGlobalScope('event', fn (Builder $query): Builder => $query->where('type', self::TYPE_EVENT));

        static::creating(function (Event $event): void {
            $event->type = self::TYPE_EVENT;
        });
    }

    public function publicUrl(): string
    {
        return PublicUrl::route('events.show', ['slug' => $this->slug]);
    }

    public function displayDate(): ?CarbonInterface
    {
        return $this->event_on ?? parent::displayDate();
    }

    protected function casts(): array
    {
        return [...parent::casts(), 'event_on' => 'immutable_date'];
    }
}
