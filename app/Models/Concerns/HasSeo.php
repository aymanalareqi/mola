<?php

namespace App\Models\Concerns;

use App\Models\Seo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasSeo
{
    public function seo(): MorphOne
    {
        return $this->morphOne(Seo::class, 'seoable');
    }

    protected static function bootHasSeo(): void
    {
        static::deleted(fn (self $model) => $model->seo()->delete());
    }
}
