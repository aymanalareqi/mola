<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[Fillable(['title', 'summary', 'image_path', 'action_label', 'action_url', 'sort_order', 'is_active'])]
class HomeSlide extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'summary', 'action_label'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
