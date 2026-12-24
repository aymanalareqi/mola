<?php

namespace App\Models;

use App\Mason\MinistrySection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[Fillable(['slug', 'title', 'summary', 'icon_path', 'sort_order', 'published', 'content'])]
class ContentPage extends Model
{
    use HasTranslations;

    public const string MINISTRY_OVERVIEW = 'ministry-overview';

    public const string ICON_DIRECTORY = 'content-pages/page-icons';

    /** @var list<string> */
    public array $translatable = ['title', 'summary'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @return array<array<string, mixed>> */
    public function masonContent(): array
    {
        $content = $this->getAttribute('content');

        if (! is_array($content)) {
            return [];
        }

        return array_map(MinistrySection::normalizeBlock(...), $content['content'] ?? $content);
    }

    protected function casts(): array
    {
        return ['published' => 'boolean', 'content' => 'array', 'sort_order' => 'integer'];
    }
}
