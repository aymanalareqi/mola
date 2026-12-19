<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[Fillable(['image_path', 'alt_text', 'caption', 'sort_order'])]
class GalleryPhoto extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['alt_text', 'caption'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }
}
