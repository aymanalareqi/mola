@use(App\Mason\MinistrySection)
<ul class="grid gap-3 border-s border-site-gold/40 ps-3 text-sm leading-6 text-site-ink">
    @foreach ($units as $unit)
        @php
            $name = MinistrySection::localized($unit['name'] ?? null);
            $children = array_filter((array) ($unit['children'] ?? []), 'is_array');
        @endphp
        <li data-branch class="relative min-w-0 before:absolute before:top-3 before:-start-3 before:w-2 before:border-t before:border-site-gold">
            @if ($children)
                <details>
                    <summary class="flex cursor-pointer items-center justify-between gap-1 font-semibold">
                        <span data-name>{{ $name }}</span>
                        <x-site.icon name="icons/chevron-down" class="size-5" />
                    </summary>
                    <div class="mt-2">
                        @include('mason.organization-units', ['units' => $children])
                    </div>
                </details>
            @else
                <span data-name>{{ $name }}</span>
            @endif
        </li>
    @endforeach
</ul>
