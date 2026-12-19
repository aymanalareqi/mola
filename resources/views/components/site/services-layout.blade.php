@use(App\Models\ElectronicService)
@use(App\Support\PublicUrl)
@props(['consultation' => false, 'followUp' => false, 'serviceTitle' => null])

@php($consultationService = ElectronicService::publishedConsultation())

<div class="site-container py-6 sm:py-9">
    <x-site.page-heading :class="$serviceTitle ? 'bg-none!' : 'site-page-heading--ministry'">
        {{ __('website.navigation.electronic_services') }}
        @if ($serviceTitle)
            <x-slot:breadcrumb>
                <a href="{{ PublicUrl::route('services.index') }}" class="hover:underline">{{ __('website.navigation.electronic_services') }}</a>
                <span aria-hidden="true"> / </span>
                <span aria-current="page" class="font-semibold text-site-ink">{{ $serviceTitle }}</span>
            </x-slot:breadcrumb>
        @else
            <x-slot:description>{{ __('website.services.intro') }}</x-slot:description>
        @endif
    </x-site.page-heading>

    <div class="mt-3 grid items-start gap-4 lg:grid-cols-[minmax(0,264px)_minmax(0,1fr)] lg:gap-8">
        <nav aria-labelledby="services-sections" class="rounded-xl border border-site-border bg-site-paper p-3.5">
            <h2 id="services-sections" class="mb-3 text-lg font-semibold text-site-muted">{{ __('website.services.sections') }}</h2>

            <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
                @foreach ([
                    ['services.index', __('website.services.directory'), 'directory', ! $consultation && ! $followUp],
                    ...($consultationService ? [
                        ['services.consultation', $consultationService->title, 'consultation', $consultation && ! $followUp],
                    ] : []),
                    ['services.request-follow-up', __('website.service_requests.follow_up'), 'consultation', $followUp],
                ] as [$route, $label, $icon, $active])
                    <li>
                        <a href="{{ PublicUrl::route($route) }}" @if ($active) aria-current="page" @endif
                            @class([
                                'flex min-h-11 items-center gap-2.5 rounded-lg px-2.5 py-2 font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red',
                                'bg-site-red text-white' => $active,
                                'text-site-muted hover:bg-site-red/10 hover:text-site-red' => ! $active,
                            ])>
                            <img src="{{ asset('images/mola/site/services/'.$icon.($active ? '-active' : '').'.svg') }}" alt="" class="shrink-0">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="grid min-w-0 gap-4">
            {{ $slot }}
        </div>
    </div>
</div>
