<?php

namespace App\Livewire;

use App\Models\HomeQuickLink;
use App\Models\HomeSlide;
use App\Models\MediaPost;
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
                'url' => $this->safeUrl($link->target_url),
            ])
            ->all();

        $news = MediaPost::query()->news()->published()->latestPublished()
            ->limit(4)->get(['id', 'slug', 'title', 'cover_path', 'published_at']);

        return view('livewire.home', ['slides' => $slides, 'quickLinks' => $quickLinks, 'news' => $news]);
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
