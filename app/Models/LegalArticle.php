<?php

namespace App\Models;

use App\Policies\LegalContentPolicy;
use App\Support\MediaContent;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

#[Fillable(['number', 'title', 'body'])]
#[UsePolicy(LegalContentPolicy::class)]
class LegalArticle extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'body', 'body_text'];

    public function save(array $options = []): bool
    {
        // Keep the search and clipboard text in sync even when seeders mute model events.
        if ($this->isDirty('body')) {
            $this->attributes['body_text'] = $this->asJson(array_map(
                MediaContent::copyText(...), $this->getTranslations('body'),
            ));
        }

        return parent::save($options);
    }

    /** @return BelongsTo<LegalSection, $this> */
    public function section(): BelongsTo
    {
        return $this->belongsTo(LegalSection::class, 'legal_section_id');
    }

    public function getFallbackLocale(): string
    {
        return 'ar';
    }
}
