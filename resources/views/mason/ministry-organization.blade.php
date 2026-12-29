@use(App\Mason\Ministry\OrganizationSection)
@use(App\Mason\MinistrySection)

@php
    $head = MinistrySection::localized($settings['head'] ?? null);
    $offices = collect($settings['leadership'] ?? [])->filter(fn ($office) => is_array($office))->map(fn ($office) => [
        'name' => MinistrySection::localized($office['name'] ?? null),
        'sectors' => array_filter((array) ($office['sectors'] ?? []), 'is_array'),
    ])->filter(fn ($office) => filled($office['name']) || $office['sectors'] !== []);
    $singleBranch = $offices->filter(fn ($office) => $office['sectors'] !== [])->count() === 1;
@endphp

<div class="@container text-center">
    @if (filled($head))
        <p @class([
            'relative mx-auto w-full max-w-63 rounded-xl bg-site-red px-5 py-5 text-2xl font-bold wrap-break-word text-white md:text-[28px]',
            'after:absolute after:top-full after:left-1/2 after:h-10 after:w-px after:bg-site-gold' => $offices->isNotEmpty(),
        ])>{{ $head }}</p>
    @endif

    @if ($offices->isNotEmpty())
        <ul @class([
            'relative mt-10 grid',
            'organization-offices' => $offices->count() > 1,
            'organization-pair' => $offices->count() === 2,
        ])>
            @foreach ($offices as $office)
                @php($sectors = $office['sectors'])
                <li class="organization-office min-w-0">
                    @if (filled($office['name']))
                        <h3 @class([
                            'relative mx-auto grid min-h-18 w-full max-w-70 place-items-center rounded-[10px] bg-[#f2f1ee] px-3 py-3 text-lg font-semibold wrap-break-word text-site-night',
                            'after:absolute after:top-full after:left-1/2 after:h-10 after:w-px after:bg-site-gold' => $sectors !== [],
                        ])>{{ $office['name'] }}</h3>
                    @endif

                    @if ($sectors !== [])
                        <div @class(['@container mt-10 min-w-0', 'col-span-full' => $singleBranch && count($sectors) > 1])>
                            <ol @class([
                                'relative grid gap-y-5 rounded-xl bg-site-paper text-center',
                                '@min-[22rem]:grid-cols-2' => count($sectors) > 1,
                                'organization-sector-row' => count($sectors) <= 4,
                                '@min-[48rem]:grid-cols-4' => count($sectors) > 4,
                            ]) style="--sector-count: {{ count($sectors) }}">
                                @foreach ($sectors as $sector)
                                    <li data-card-reveal class="relative min-w-0 px-4 py-5 @min-[48rem]:px-3">
                                        <div class="relative mx-auto mb-2 size-4.5 rounded-full {{ $loop->first ? 'bg-site-red' : 'bg-site-gold' }}" aria-hidden="true"></div>
                                        <span class="text-[13px] font-medium text-site-red" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <h4 class="mt-3 text-lg leading-normal font-semibold wrap-break-word text-site-night">{{ MinistrySection::localized($sector['title'] ?? null) }}</h4>
                                        @php($units = OrganizationSection::localizedNames($sector['units'] ?? []))
                                        @if ($units !== [])
                                            <div class="mx-auto my-5 hidden h-10 w-px bg-site-gold @min-[48rem]:block" aria-hidden="true"></div>
                                            <ul class="mx-auto mt-4 grid max-w-max gap-4 text-start text-sm font-medium text-site-ink @min-[48rem]:gap-6">
                                                @foreach ($units as $unit)
                                                    <li class="flex items-baseline gap-2">
                                                        <span class="relative -top-0.5 size-1.5 shrink-0 rounded-full bg-site-red" aria-hidden="true"></span>
                                                        <span class="min-w-0 wrap-break-word">{{ $unit }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</div>
