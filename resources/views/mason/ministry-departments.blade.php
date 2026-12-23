@use(App\Mason\MinistrySection)

@php
    $sectors = collect($items)->map(fn ($item) => [
        'title' => MinistrySection::localized($item['title'] ?? null),
        'units' => $lines(MinistrySection::localized($item['body'] ?? null)),
    ]);
@endphp

@if ($sectors->isNotEmpty())
    <dl class="grid grid-cols-2 divide-x divide-site-border rounded-xl bg-site-paper p-4 text-center rtl:divide-x-reverse">
        @foreach (['sectors' => $sectors->count(), 'departments' => $sectors->sum(fn ($sector) => count($sector['units']))] as $key => $count)
            <div class="flex flex-col-reverse gap-1 px-3">
                <dt class="font-medium text-site-muted">{{ __('website.ministry.organization_'.$key) }}</dt>
                <dd class="text-3xl font-bold tabular-nums text-site-red">{{ str_pad((string) $count, 2, '0', STR_PAD_LEFT) }}</dd>
            </div>
        @endforeach
    </dl>

    <ol class="mt-6 grid gap-4 sm:grid-cols-2">
        @foreach ($sectors as $sector)
            <li data-card-reveal class="min-w-0 rounded-xl border border-site-border bg-white p-5">
                <div class="flex items-start gap-3">
                    <span aria-hidden="true" class="grid size-9 shrink-0 place-items-center rounded-lg bg-site-red/10 font-semibold text-site-red">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="text-lg font-bold wrap-break-word text-site-night">{{ $sector['title'] }}</h3>
                </div>
                @if ($sector['units'] !== [])
                    <ul class="mt-4 grid list-disc gap-2 border-t border-site-border pt-4 ps-5 text-site-muted marker:text-site-red">
                        @foreach ($sector['units'] as $unit)
                            <li class="wrap-break-word">{{ $unit }}</li>
                        @endforeach
                    </ul>
                @endif
            </li>
        @endforeach
    </ol>
@endif
