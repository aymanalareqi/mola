@use(Illuminate\Support\Facades\Storage)
@props(['article', 'compact' => false, 'showDate' => true])

<a href="{{ $article->publicUrl() }}" @class([
    'group flex h-full min-w-0 items-center gap-2.5 rounded-[14px] p-4 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red',
    'flex-row-reverse bg-white' => ! $compact,
    'bg-site-paper sm:gap-6' => $compact,
])>
    <img src="{{ Storage::url($article->cover_path) }}" loading="lazy" alt="" @class([
        'shrink-0 rounded-[10px] object-cover',
        'h-20 w-25 sm:h-[119px] sm:w-[150px]' => ! $compact,
        'size-20 sm:size-25' => $compact,
    ])>
    <div class="min-w-0 flex-1 space-y-2.5">
        @if ($showDate && ($date = $article->displayDate()))
            <time datetime="{{ $date->toDateString() }}" class="block text-sm leading-[22px] font-medium text-site-red">{{ $date->format('Y/m/d') }}</time>
        @endif
        <h3 class="text-lg leading-7 font-semibold wrap-break-word text-site-night group-hover:underline lg:leading-8">{{ $article->title }}</h3>
    </div>
</a>
