<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[Fillable(['title', 'description', 'icon_path', 'target_url', 'sort_order', 'published'])]
class HomeQuickLink extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'description'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }
}
