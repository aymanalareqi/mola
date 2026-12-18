<?php

namespace App\Models;

use App\Policies\LegalContentPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[Fillable(['number', 'title', 'body'])]
#[UsePolicy(LegalContentPolicy::class)]
class LegalArticle extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['title', 'body'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }
}
