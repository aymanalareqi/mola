@if ($paginator->hasPages())
    <nav aria-label="{{ __('website.agreements.pagination') }}"
        class="justify-self-end rounded-lg border border-[#f2f1ee] bg-white px-2 py-1.5 sm:px-5">
        <ul class="flex flex-wrap items-center gap-x-2 gap-y-1 sm:gap-x-4">
            <li>
                @if ($paginator->onFirstPage())
                    <span aria-hidden="true" class="grid h-10 w-7 place-items-center opacity-35">
                        <img src="{{ asset('images/mola/site/legislation/agreements/page-right.svg') }}" alt="" class="ltr:rotate-180">
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('website.agreements.previous_page') }}"
                        class="grid h-10 w-7 place-items-center rounded-lg hover:bg-site-paper focus-visible:outline-2 focus-visible:outline-site-red">
                        <img src="{{ asset('images/mola/site/legislation/agreements/page-right.svg') }}" alt="" class="ltr:rotate-180">
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li aria-hidden="true" class="text-site-muted">{{ $element }}</li>
                @else
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page === $paginator->currentPage())
                                <span aria-current="page" class="grid min-h-10 min-w-9 place-items-center rounded-lg bg-site-red px-2.5 text-xl text-white">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" aria-label="{{ __('website.agreements.page_number', ['number' => $page]) }}"
                                    class="grid min-h-10 min-w-[26px] place-items-center rounded-lg px-1 text-xl text-site-muted hover:bg-site-paper hover:text-site-red focus-visible:outline-2 focus-visible:outline-site-red">
                                    {{ $page }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('website.agreements.next_page') }}"
                        class="grid h-10 w-7 place-items-center rounded-lg hover:bg-site-paper focus-visible:outline-2 focus-visible:outline-site-red">
                        <img src="{{ asset('images/mola/site/legislation/agreements/page-left.svg') }}" alt="" class="ltr:rotate-180">
                    </a>
                @else
                    <span aria-hidden="true" class="grid h-10 w-7 place-items-center opacity-35">
                        <img src="{{ asset('images/mola/site/legislation/agreements/page-left.svg') }}" alt="" class="ltr:rotate-180">
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
