<?php

namespace App\Models;

use App\Enums\MinistryPage;
use App\Mason\Ministry\TextSection;
use App\Mason\MinistrySection;
use App\Support\PublicUrl;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

#[Fillable(['slug', 'title', 'summary', 'icon_path', 'sort_order', 'published', 'content'])]
class ContentPage extends Model
{
    use Concerns\HasSeo;
    use HasTranslations;

    public const string MINISTRY_OVERVIEW = 'ministry-overview';

    public const string ICON_DIRECTORY = 'content-pages/page-icons';

    /** @var list<string> */
    public array $translatable = ['title', 'summary'];

    public function ministryPage(): ?MinistryPage
    {
        return MinistryPage::tryFrom($this->slug);
    }

    public function publicPath(): string
    {
        return '/ministry'.($this->ministryPage()?->path() ?? '/'.$this->slug);
    }

    public function navigationKey(): string
    {
        // Saved menu links must survive changes to a custom page's slug.
        return 'ministry.'.($this->ministryPage()?->routeSuffix() ?? 'page.'.$this->getKey());
    }

    public function publicUrl(): string
    {
        return $this->ministryPage()
            ? PublicUrl::route($this->navigationKey())
            : PublicUrl::route('ministry.show', ['slug' => $this->slug]);
    }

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

        $blocks = array_map(MinistrySection::normalizeBlock(...), $content['content'] ?? $content);

        // Older overview records include the introductory heading in the first text block.
        if ($this->ministryPage() === MinistryPage::Overview) {
            foreach ($blocks as $index => $block) {
                if (data_get($block, 'attrs.id') === TextSection::getId()) {
                    unset($blocks[$index]['attrs']['config']['title'], $blocks[$index]['attrs']['preview'], $blocks[$index]['attrs']['outlineLabel']);

                    break;
                }
            }
        }

        return $blocks;
    }

    protected function casts(): array
    {
        return ['published' => 'boolean', 'content' => 'array', 'sort_order' => 'integer'];
    }
}
