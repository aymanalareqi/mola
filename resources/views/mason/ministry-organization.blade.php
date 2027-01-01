@use(App\Mason\MinistrySection)

@php
    $head = MinistrySection::localized($settings['head'] ?? null);
    $offices = collect($settings['leadership'] ?? [])->filter(fn ($office) => is_array($office))->map(fn ($office) => [
        'name' => MinistrySection::localized($office['name'] ?? null),
        'sectors' => array_filter((array) ($office['sectors'] ?? []), 'is_array'),
    ])->filter(fn ($office) => filled($office['name']) || $office['sectors'] !== []);
    $singleBranch = $offices->filter(fn ($office) => $office['sectors'] !== [])->count() === 1;
@endphp

<div data-org-chart class="@container min-w-0 text-center [overflow-wrap:anywhere]">
    @if ($publicPage && $offices->isNotEmpty())
        <div data-tools hidden class="mb-7 flex flex-wrap items-center gap-2">
            <label class="flex min-h-11 min-w-0 flex-[1_1_15rem] items-center gap-2 rounded-xl border border-site-border px-3 focus-within:border-site-red">
                <svg aria-hidden="true" class="size-5 shrink-0 text-site-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
                <input type="search" aria-label="{{ __('website.ministry.chart_search') }}" placeholder="{{ __('website.ministry.chart_search') }}" class="min-w-0 flex-1 bg-transparent text-start outline-none">
            </label>
            @foreach (['expand', 'collapse'] as $action)
                <button type="button" data-action="{{ $action }}" class="min-h-11 flex-auto rounded-xl border border-site-border px-4 text-sm font-semibold text-site-red hover:bg-site-paper disabled:opacity-50 @min-[36rem]:flex-none">
                    {{ __('website.ministry.chart_'.$action) }}
                </button>
            @endforeach
        </div>
        <p role="status" hidden class="rounded-xl bg-site-paper p-5 text-site-muted">{{ __('website.ministry.chart_empty') }}</p>
    @endif
    @if (filled($head))
        <p data-name @class([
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
                <li data-branch class="organization-office min-w-0">
                    @if (filled($office['name']))
                        <h3 @class([
                            'relative mx-auto grid min-h-18 w-full max-w-70 place-items-center rounded-[10px] bg-[#f2f1ee] px-3 py-3 text-lg font-semibold wrap-break-word text-site-night',
                            'after:absolute after:top-full after:left-1/2 after:h-10 after:w-px after:bg-site-gold' => $sectors !== [],
                        ])>
                            @if ($sectors !== [] && $publicPage)
                                <button type="button" data-office aria-expanded="true" class="flex min-h-11 w-full items-center justify-center gap-2">
                                    <span data-name>{{ $office['name'] }}</span>
                                    <x-site.icon name="icons/chevron-down" class="size-6 text-site-red" />
                                </button>
                            @else
                                <span data-name>{{ $office['name'] }}</span>
                            @endif
                        </h3>
                    @endif

                    @if ($sectors !== [])
                        <div data-sectors @class(['@container mt-10 min-w-0', 'col-span-full' => $singleBranch && count($sectors) > 1])>
                            <ol @class([
                                'relative grid gap-y-5 rounded-xl bg-site-paper text-center',
                                '@min-[22rem]:grid-cols-2' => count($sectors) > 1,
                                'organization-sector-row' => count($sectors) <= 4,
                                '@min-[48rem]:grid-cols-4' => count($sectors) > 4,
                            ]) style="--sector-count: {{ count($sectors) }}">
                                @foreach ($sectors as $sector)
                                    @php($units = array_filter((array) ($sector['units'] ?? []), 'is_array'))
                                    <li data-branch class="relative min-w-0 px-1.5">
                                        @php($card = $units ? 'details' : 'div')
                                        @php($header = $units ? 'summary' : 'div')
                                        <{{ $card }} data-sector @if ($units && (!$publicPage || count($sectors) <= 4)) open @endif
                                            class="relative rounded-xl border border-site-border bg-white text-start open:border-site-gold/60">
                                            <{{ $header }} @class(['flex min-h-16 items-center gap-2 rounded-xl p-3 font-semibold text-site-night', 'cursor-pointer hover:bg-site-paper' => $units])>
                                                <span aria-hidden="true" class="grid size-8 shrink-0 place-items-center rounded-lg bg-site-red/10 text-sm font-bold text-site-red">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                                <span data-name class="min-w-0 flex-1">{{ MinistrySection::localized($sector['title'] ?? null) }}</span>
                                                @if ($units)
                                                    <x-site.icon name="icons/chevron-down" class="size-5 text-site-red" />
                                                @endif
                                            </{{ $header }}>
                                            @if ($units)
                                                <div class="mx-3 border-t border-site-border py-4">
                                                    @include('mason.organization-units')
                                                </div>
                                            @endif
                                        </{{ $card }}>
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
