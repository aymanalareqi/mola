<?php

namespace App\Models;

use App\Enums\ContactSubject;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** @property-read CarbonImmutable|null $handled_at */
#[Fillable(['full_name', 'email', 'phone', 'subject', 'message'])]
class ContactMessage extends Model
{
    protected function casts(): array
    {
        return [
            'subject' => ContactSubject::class,
            'handled_at' => 'immutable_datetime',
        ];
    }

    public function markReviewed(): void
    {
        static::query()->whereKey($this->getKey())->whereNull('handled_at')->update(['handled_at' => now()]);
        $this->refresh();
    }
}
