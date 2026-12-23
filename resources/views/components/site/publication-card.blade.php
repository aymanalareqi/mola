@use(App\Support\PublicUrl)
@use(Illuminate\Support\Facades\Storage)
@props(['publication'])

<article class="flex h-full min-w-0 flex-col rounded-2xl border border-site-border bg-white px-4 py-6">
    @if ($publication->cover_path)
        <div class="relative mx-auto mb-6 grid h-50 w-[155px] max-w-full place-items-center">
            <img src="{{ asset('images/mola/site/home/publication-backing.svg') }}" alt="" loading="lazy" class="absolute max-h-full max-w-full ltr:scale-x-[-1]">
            <img src="{{ Storage::disk('uploads')->url($publication->cover_path) }}" alt="" loading="lazy" class="relative h-[187px] max-w-full w-[140px] object-contain">
        </div>
    @endif
    <h3 class="text-xl leading-8 font-bold wrap-break-word text-site-night">{{ $publication->title }}</h3>
    @if ($publication->downloadablePath() !== null)
        <div class="mt-auto pt-5">
            <div class="border-t border-site-border pt-4">
                <a href="{{ PublicUrl::route('publications.download', ['slug' => $publication->slug]) }}"
                    aria-label="{{ __('website.publications.download_title', ['title' => $publication->title]) }}"
                    class="flex min-h-12 w-full items-center justify-center gap-2.5 rounded-[10px] border border-site-red/25 bg-site-red/8 px-4 font-bold text-site-red hover:bg-site-red/15 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                    {{ __('website.publications.download') }}
                    <img src="{{ asset('images/mola/site/publications/download.svg') }}" alt="" width="24" height="24">
                </a>
            </div>
        </div>
    @endif
</article>
