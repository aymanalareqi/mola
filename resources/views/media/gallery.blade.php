@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)

<x-site.media-index :section="$section" :entries="$entries">
    <ul class="mt-4 grid gap-x-6 gap-y-4 sm:grid-cols-2">
        @foreach ($entries as $entry)
            <li data-card-reveal class="min-w-0">
                <a href="{{ PublicUrl::route($section.'.show', ['slug' => $entry->slug]) }}" class="group block h-full overflow-hidden rounded-2xl bg-white shadow-[0_4px_4px_#c0c0c040] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
                    <div class="relative">
                        <img src="{{ Storage::disk('uploads')->url($section === 'videos' ? $entry->thumbnail_path : $entry->cover_path) }}" alt="" loading="lazy"
                            @class(['aspect-[2.28] w-full object-cover', 'brightness-[.55]' => $section === 'videos'])>
                        @if ($section === 'videos')
                            <span class="absolute inset-0 grid place-items-center">
                                <span class="grid size-[68px] place-items-center rounded-full bg-white/30 group-hover:bg-white/45">
                                    <img src="{{ asset('images/mola/site/media/play.svg') }}" alt="">
                                </span>
                            </span>
                        @elseif ($entry->photos_count > 0)
                            <span class="absolute end-4 top-4 rounded-lg bg-black/55 px-4 py-1 text-sm text-white">
                                {{ trans_choice('website.photos.count', $entry->photos_count, ['count' => $entry->photos_count]) }}
                            </span>
                        @endif
                    </div>
                    <div class="grid gap-2 p-4">
                        <time datetime="{{ $entry->published_at->toDateString() }}" class="text-sm leading-[22px] font-medium text-site-red">{{ $entry->published_at->translatedFormat('l · Y/m/d') }}</time>
                        <h3 class="text-xl leading-8 font-bold wrap-break-word text-site-night group-hover:underline">{{ $entry->title }}</h3>
                    </div>
                </a>
            </li>
        @endforeach
    </ul>
</x-site.media-index>
