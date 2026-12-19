@use(App\Support\PublicUrl)
@props(['section', 'title'])

<x-site.page-heading class="site-page-heading--ministry">
    <x-slot:breadcrumb>
        <a href="{{ PublicUrl::route('news.index') }}" class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ __('website.navigation.media_center') }}</a>
        <span aria-hidden="true"> / </span>
        <a href="{{ PublicUrl::route($section.'.index') }}" class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ __('website.'.$section.'.title') }}</a>
    </x-slot:breadcrumb>
    {{ $title }}
</x-site.page-heading>
