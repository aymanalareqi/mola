<?php

namespace App\Livewire;

use App\Models\GazetteIssue;
use App\Models\HomeQuickLink;
use App\Models\HomeSlide;
use App\Models\MediaPost;
use App\Support\PublicUrl;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;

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
                'url' => $link->target_url === route('gazette.index', absolute: false)
                    ? PublicUrl::route('gazette.index')
                    : $this->safeUrl($link->target_url),
            ])
            ->all();

        $news = MediaPost::query()->news()->published()->latestPublished()
            ->limit(4)->get(['id', 'slug', 'title', 'cover_path', 'published_at']);

        $gazetteIssues = GazetteIssue::query()->published()->latestPublished()
            ->limit(3)->get(['id', 'slug', 'title', 'issue_number', 'published_on', 'cover_path']);

        return view('livewire.home', ['slides' => $slides, 'quickLinks' => $quickLinks, 'news' => $news, 'gazetteIssues' => $gazetteIssues]);
    }

    private function safeUrl(?string $url): ?string
    {
        if ($url === null) {
            return null;
        }

        if (preg_match('~\A/(?!/)[^\s\x5c]*\z~u', $url) === 1) {
            return $url;
        }

        return filter_var($url, FILTER_VALIDATE_URL) && in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)
            ? $url
            : null;
    }
}
