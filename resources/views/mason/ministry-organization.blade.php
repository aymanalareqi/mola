@use(App\Mason\MinistrySection)

@php
    $leadership = array_slice($leaders, 1);
    $connectSectors = count($leadership) === 2 && count($items) === 4;
@endphp

<div class="@container text-center">
    @if ($leaders !== [])
        <p @class([
            'relative mx-auto w-full max-w-63 rounded-xl bg-site-red px-5 py-5 text-2xl font-bold wrap-break-word text-white md:text-[28px]',
            'after:absolute after:top-full after:left-1/2 after:h-10 after:w-px after:bg-site-gold' => $leadership !== [],
        ])>{{ $leaders[0] }}</p>
    @endif

    @if ($leadership !== [])
        <ul @class([
            'relative mt-10 grid grid-cols-2 gap-x-6 gap-y-3 px-[7%]',
            'before:absolute before:inset-x-[28.5%] before:top-0 before:border-t before:border-site-gold' => count($leadership) === 2,
            'pb-10 @min-[48rem]:pb-22' => $items !== [],
        ])>
            @foreach ($leadership as $leader)
                <li data-card-reveal @class([
                    'relative mx-auto mt-5 grid min-h-18 w-full max-w-70 place-items-center rounded-[10px] bg-[#f2f1ee] px-3 py-3 text-lg font-semibold wrap-break-word text-site-night',
                    'before:absolute before:bottom-full before:left-1/2 before:h-5 before:w-px before:bg-site-gold' => count($leadership) === 2,
                    'after:absolute after:top-full after:left-1/2 after:hidden after:h-22 after:w-px after:bg-site-gold @min-[48rem]:after:block' => $loop->first && $connectSectors,
                ])>{{ $leader }}</li>
            @endforeach
        </ul>
    @endif

    @if ($items !== [])
        <ol @class([
            'relative grid gap-x-5 gap-y-7 @min-[22rem]:grid-cols-2 @min-[48rem]:grid-cols-4',
            'mt-8' => $leadership === [] && $leaders !== [],
            'before:absolute before:inset-x-[12.5%] before:top-0 before:hidden before:border-t before:border-site-gold @min-[48rem]:before:block' => $connectSectors,
        ])>
            @foreach ($items as $item)
                <li data-card-reveal @class(['relative min-w-0 rounded-xl bg-site-paper px-4 py-5 @min-[48rem]:rounded-none @min-[48rem]:bg-transparent @min-[48rem]:px-1',
                    '@min-[48rem]:pt-7 before:absolute before:left-1/2 before:top-0 before:hidden before:h-8 before:w-px before:bg-site-gold @min-[48rem]:before:block' => $connectSectors,
                ])>
                    <div class="relative mx-auto mb-2 size-4.5 rounded-full {{ $loop->first ? 'bg-site-red' : 'bg-site-gold' }}" aria-hidden="true"></div>
                    <span class="text-[13px] font-medium text-site-red" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-3 text-lg leading-normal font-semibold wrap-break-word text-site-night">{{ MinistrySection::localized($item['title'] ?? null) }}</h3>
                    @php($units = $lines(MinistrySection::localized($item['body'] ?? null)))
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
    @endif
</div>
