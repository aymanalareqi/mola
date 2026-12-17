<?php

namespace App\Livewire;

use App\Models\HomeSlide;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.site.layout')]
class Home extends Component
{
    #[Locked]
    public int $slideIndex = 0;

    public function selectSlide(int $index): void
    {
        if ($this->slides()->has($index)) {
            $this->slideIndex = $index;
        }
    }

    public function moveSlide(int $direction): void
    {
        $count = $this->slides()->count();

        if ($count > 1 && in_array($direction, [-1, 1], true)) {
            $this->slideIndex = ($this->slideIndex % $count + $direction + $count) % $count;
        }
    }

    public function render(): View
    {
        $slides = $this->slides();
        $activeIndex = $slides->has($this->slideIndex) ? $this->slideIndex : 0;
        $slide = $slides->get($activeIndex);

        return view('livewire.home', [
            'slide' => $slide,
            'slideCount' => $slides->count(),
            'activeIndex' => $activeIndex,
            'imageUrl' => $slide ? Storage::url($slide->image_path) : null,
            'actionUrl' => $this->safeActionUrl($slide?->action_url),
        ]);
    }

    /** @return Collection<int, HomeSlide> */
    private function slides(): Collection
    {
        return HomeSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function safeActionUrl(?string $url): ?string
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
