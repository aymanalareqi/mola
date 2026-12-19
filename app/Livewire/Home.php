<?php

namespace App\Livewire;

use App\Models\HomeQuickLink;
use App\Models\HomeSlide;
use App\Models\MediaPost;
use App\Models\Publication;
use App\Support\PublicUrl;
use App\Support\SiteSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

#[Layout('components.site.layout')]
class Home extends Component
{
    public function render(): View
    {
        $slides = HomeSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HomeSlide $slide): array => [
                'title' => $slide->title,
                'summary' => $slide->summary,
                'imageUrl' => Storage::url($slide->image_path),
                'actionUrl' => $this->safeUrl($slide->action_url),
                'actionLabel' => $slide->action_label,
            ])
            ->all();

        $quickLinks = HomeQuickLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HomeQuickLink $link): array => [
                'title' => $link->title,
                'description' => $link->description,
                'iconUrl' => Storage::url($link->icon_path),
                'url' => $this->safeUrl($link->target_url),
            ])
            ->all();

        $news = MediaPost::query()->news()->published()->latestPublished()
            ->limit(4)->get(['id', 'slug', 'title', 'cover_path', 'published_at']);

        $settings = SiteSettings::current();
        $homepage = $settings->group('homepage');
        $publicationIds = $homepage['homepage_publications'];
        $published = Publication::query()->published();

        if ($publicationIds === []) {
            $publications = $published->latest('published_at')->latest('id')->limit(3)->get();
        } else {
            $selected = $published->whereKey($publicationIds)->get()->keyBy('id');
            $publications = collect($publicationIds)->map(fn ($id) => $selected->get($id))->filter();
        }

        $indicators = $homepage['homepage_indicators'];
        $awareness = collect($homepage['homepage_awareness'])->map(function (array $message): array {
            $url = $this->safeUrl($message['target_url'] ?? null);

            return [
                'title' => SiteSettings::translation($message['title']),
                'description' => SiteSettings::translation($message['description']),
                'url' => $url !== null && str_starts_with($url, '/') ? LaravelLocalization::localizeURL($url) : $url,
            ];
        });

        return view('livewire.home', compact('slides', 'quickLinks', 'news', 'publications', 'indicators', 'awareness'))
            ->layoutData(['siteSettings' => $settings]);
    }

    private function safeUrl(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        if (preg_match('~\A/(?!/)[^\s\x5c]*\z~u', $url) === 1) {
            return match ($url) {
                '/legislation/constitution' => PublicUrl::route('legislation.index'),
                '/services' => PublicUrl::route('services.index'),
                '/legislation/laws' => PublicUrl::route('legislation.laws.index'),
                '/gazette' => PublicUrl::route('gazette.index'),
                '/legal-library' => PublicUrl::route('legal-library.index'),
                default => $url,
            };
        }

        return filter_var($url, FILTER_VALIDATE_URL) && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)
            ? $url
            : null;
    }
}
