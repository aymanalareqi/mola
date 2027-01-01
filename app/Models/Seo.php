<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Translatable\HasTranslations;

#[Fillable(['title', 'description', 'keywords', 'og_image'])]
class Seo extends Model
{
    use HasTranslations;

    public array $translatable = ['title', 'description', 'keywords'];

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }
}
