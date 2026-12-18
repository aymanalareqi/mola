@props(['name', 'label', 'options', 'selected' => null, 'description' => null])

<div class="relative min-w-0"
    @if ($description) x-data="{ selected: @js((string) $selected), enhanced: false }" x-init="enhanced = true" @endif>
    <label for="library-filter-{{ $name }}" class="sr-only">{{ $label }}</label>
    <select id="library-filter-{{ $name }}" name="{{ $name }}"
        @if ($description) x-ref="select" x-model="selected" x-bind:hidden="enhanced" @endif
        class="min-h-12 w-full appearance-none rounded-lg border border-site-border bg-white ps-4 pe-9 text-sm focus-visible:outline-2 focus-visible:outline-site-red">
        <option value="">{{ $label }}</option>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" @selected((string) $value === (string) $selected)>{{ $text }}</option>
        @endforeach
    </select>

    @if ($description)
        <button type="button" hidden x-bind:hidden="!enhanced" x-on:click="$refs.dialog.showModal()"
            aria-haspopup="dialog" aria-controls="library-dialog-{{ $name }}"
            class="flex min-h-12 w-full items-center rounded-lg border border-site-border bg-white ps-4 pe-9 text-start text-sm focus-visible:outline-2 focus-visible:outline-site-red">
            <span class="wrap-break-word" x-text="Array.from($refs.select.options).find(option => option.value === selected)?.textContent">{{ $options[$selected] ?? $label }}</span>
        </button>

        <dialog id="library-dialog-{{ $name }}" x-ref="dialog" aria-labelledby="library-dialog-title-{{ $name }}"
            class="fixed inset-0 m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-[536px] overflow-y-auto rounded-2xl border border-site-border bg-white p-6 text-site-night backdrop:bg-site-night/45">
            <h3 id="library-dialog-title-{{ $name }}" class="text-2xl font-semibold">{{ $label }}</h3>
            <p class="mt-3 text-site-muted">{{ $description }}</p>
            <ul class="mt-3 grid gap-3">
                @foreach ($options as $value => $text)
                    <li>
                        <button type="button" x-on:click="selected = @js((string) $value); $refs.dialog.close()"
                            x-bind:aria-pressed="selected === @js((string) $value)"
                            class="min-h-12 w-full rounded-[10px] border border-site-border px-3 font-semibold hover:bg-site-paper focus-visible:outline-2 focus-visible:outline-site-red aria-pressed:border-site-red aria-pressed:text-site-red">
                            {{ $text }}
                        </button>
                    </li>
                @endforeach
                <li x-show="selected !== ''">
                    <button type="button" x-on:click="selected = ''; $refs.dialog.close()"
                        class="min-h-12 w-full rounded-[10px] border border-site-border px-3 font-semibold hover:bg-site-paper focus-visible:outline-2 focus-visible:outline-site-red">
                        {{ __('website.library.clear_filter') }}
                    </button>
                </li>
            </ul>
            <button type="button" x-on:click="$refs.dialog.close()"
                class="mt-3 min-h-12 w-full rounded-[10px] bg-site-night px-3 font-medium text-white hover:bg-site-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red">
                {{ __('website.library.close') }}
            </button>
        </dialog>
    @endif

    <img src="{{ asset('images/mola/site/gazette/chevron.svg') }}" alt="" class="pointer-events-none absolute end-4 top-1/2 -translate-y-1/2">
</div>
