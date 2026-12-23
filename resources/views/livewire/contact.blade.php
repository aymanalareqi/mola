<div class="site-container py-6 sm:py-9">
    <x-site.page-heading class="site-page-heading--ministry">
        {{ __('website.contact.title') }}
        <x-slot:description>{{ __('website.contact.description') }}</x-slot:description>
    </x-site.page-heading>

    <div class="mt-8 grid items-start gap-5 lg:grid-cols-[minmax(0,456fr)_minmax(0,850fr)] lg:gap-[30px]">
        <aside aria-label="{{ __('website.navigation.contact_information') }}" class="grid gap-2.5">
            <dl data-card-reveal class="rounded-2xl border border-site-border bg-site-paper p-5 sm:p-6">
                <div class="grid grid-cols-[auto_minmax(0,1fr)] items-start gap-2.5">
                    <div class="grid size-14 shrink-0 place-items-center rounded-full bg-[#f2f1ee] sm:size-16">
                        <img src="{{ asset('images/mola/site/contact/location.svg') }}" alt="">
                    </div>
                    <div>
                        <dt class="text-lg font-semibold text-site-night">{{ __('website.contact.address') }}</dt>
                        <dd class="mt-1 text-site-muted">{{ $settings->localized('address') }}</dd>
                        @if ($settings->values['map_url'])
                            <dd class="mt-1">
                                <a href="{{ $settings->values['map_url'] }}" class="inline-flex min-h-7 items-center gap-1.5 rounded text-sm font-semibold text-site-red hover:underline focus-visible:outline-2 focus-visible:outline-site-red">
                                    {{ __('website.contact.map') }}
                                    <img src="{{ asset('images/mola/site/contact/external.svg') }}" alt="">
                                </a>
                            </dd>
                        @endif
                    </div>
                </div>

                @if ($settings->values['phones'] !== [])
                    <div class="mt-5 grid grid-cols-[auto_minmax(0,1fr)] items-center gap-2.5 sm:mt-6">
                        <div class="grid size-14 shrink-0 place-items-center rounded-full bg-[#f2f1ee] sm:size-16">
                            <img src="{{ asset('images/mola/site/contact/phone.svg') }}" alt="">
                        </div>
                        <div>
                            <dt class="text-lg font-semibold text-site-night">{{ __('website.contact.telephone') }}</dt>
                            <dd class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-site-muted">
                                @foreach ($settings->values['phones'] as $number)
                                    @unless ($loop->first)<span aria-hidden="true">•</span>@endunless
                                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', $number) }}" dir="ltr" class="rounded whitespace-nowrap hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ $number }}</a>
                                @endforeach
                            </dd>
                        </div>
                    </div>
                @endif

                <div class="mt-5 grid grid-cols-[auto_minmax(0,1fr)] items-center gap-2.5 sm:mt-6">
                    <div class="grid size-14 shrink-0 place-items-center rounded-full bg-[#f2f1ee] sm:size-16">
                        <img src="{{ asset('images/mola/site/contact/email.svg') }}" alt="">
                    </div>
                    <div>
                        <dt class="text-lg font-semibold text-site-night">{{ __('website.contact.email') }}</dt>
                        <dd class="mt-1 break-all text-site-muted">
                            <a dir="ltr" href="mailto:{{ $settings->values['email'] }}" class="rounded hover:underline focus-visible:outline-2 focus-visible:outline-site-red">{{ $settings->values['email'] }}</a>
                        </dd>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-[auto_minmax(0,1fr)] items-center gap-2.5 sm:mt-6">
                    <div class="grid size-14 shrink-0 place-items-center rounded-full bg-[#f2f1ee] sm:size-16">
                        <img src="{{ asset('images/mola/site/contact/clock.svg') }}" alt="">
                    </div>
                    <div>
                        <dt class="text-lg font-semibold text-site-night">{{ __('website.contact.hours') }}</dt>
                        <dd class="mt-1 text-site-muted">{{ $settings->localized('working_hours') ?: __('website.contact.hours_value') }}</dd>
                    </div>
                </div>
            </dl>

            @if ($socialLinks !== [])
                <section data-card-reveal class="rounded-xl border border-site-border bg-site-paper p-4">
                    <h2 class="text-lg font-semibold text-site-night">{{ __('website.contact.social') }}</h2>
                    <ul class="mt-3 flex flex-wrap gap-2 sm:gap-3">
                        @foreach ($socialLinks as $platform => $link)
                            <li>
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $link['name'] }}"
                                    class="grid size-10 place-items-center rounded-[10px] bg-[#f2f1ee] hover:bg-white focus-visible:outline-2 focus-visible:outline-site-red">
                                    <img src="{{ asset('images/mola/site/contact/'.$platform.'.svg') }}" alt="">
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </aside>

        <section aria-labelledby="contact-form-title" class="min-w-0 rounded-2xl border border-site-border bg-site-paper p-5 sm:p-8">
            <h2 id="contact-form-title" class="mb-6 text-[22px] font-bold leading-7 text-site-night">{{ __('website.contact.send_heading') }}</h2>

            @php
                $fieldClass = 'w-full rounded-[10px] border border-site-border bg-transparent px-4 py-3 text-site-ink placeholder:text-site-muted focus:border-site-red focus:outline-2 focus:outline-offset-1 focus:outline-site-red/30 aria-invalid:border-site-red';
                $placeholderAlignment = app()->getLocale() === 'ar' ? 'placeholder:text-right' : 'placeholder:text-left';
            @endphp

            <form wire:submit="send" class="grid gap-4 sm:grid-cols-2">
                @foreach ([
                    ['full_name', 'text', 'name', 150, true],
                    ['email', 'email', 'email', 255, true],
                    ['phone', 'tel', 'tel', 32, false],
                ] as [$field, $type, $autocomplete, $maxLength, $required])
                    <div class="min-w-0">
                        <label for="contact-{{ $field }}" class="mb-2 block font-semibold">
                            {{ __('website.contact.'.$field) }}
                            @if ($required)<span class="text-site-red" aria-hidden="true">*</span>@endif
                        </label>
                        <input id="contact-{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                            maxlength="{{ $maxLength }}" wire:model="{{ $field }}" placeholder="{{ __('website.contact.placeholder.'.$field) }}"
                            @required($required) dir="{{ $field === 'full_name' ? 'auto' : 'ltr' }}"
                            @error($field) aria-invalid="true" aria-describedby="contact-{{ $field }}-error" @enderror
                            class="{{ $fieldClass }} {{ $placeholderAlignment }} h-[50px] text-start">
                        @error($field)
                            <p id="contact-{{ $field }}-error" class="mt-1 text-sm text-site-red">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <div class="min-w-0">
                    <label for="contact-subject" class="mb-2 block font-semibold">{{ __('website.contact.subject') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                    <div class="relative">
                        <select id="contact-subject" name="subject" wire:model="subject" required
                            @error('subject') aria-invalid="true" aria-describedby="contact-subject-error" @enderror
                            class="{{ $fieldClass }} h-[50px] appearance-none pe-12">
                            <option value="" disabled>{{ __('website.contact.placeholder.subject') }}</option>
                            @foreach ($subjects as $subjectOption)
                                <option value="{{ $subjectOption->value }}">{{ __('website.contact.subjects.'.$subjectOption->value) }}</option>
                            @endforeach
                        </select>
                        <x-site.icon name="icons/chevron-down" class="size-6 text-site-muted pointer-events-none absolute end-4 top-1/2 -translate-y-1/2" />
                    </div>
                    @error('subject')
                        <p id="contact-subject-error" class="mt-1 text-sm text-site-red">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="contact-message" class="mb-2 block font-semibold">{{ __('website.contact.message') }} <span class="text-site-red" aria-hidden="true">*</span></label>
                    <textarea id="contact-message" name="message" wire:model="message" rows="6" maxlength="5000" dir="auto" required
                        placeholder="{{ __('website.contact.placeholder.message') }}"
                        @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror
                        class="{{ $fieldClass }} {{ $placeholderAlignment }} min-h-40 resize-y sm:min-h-[196px]"></textarea>
                    @error('message')
                        <p id="contact-message-error" class="mt-1 text-sm text-site-red">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-3 sm:col-span-2">
                    <div class="flex justify-end">
                        <button type="submit" wire:loading.attr="disabled" wire:target="send"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-site-red px-6 py-2.5 font-semibold text-white hover:bg-site-red-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-site-red disabled:opacity-65">
                            <img src="{{ asset('images/mola/site/contact/send.svg') }}" alt="" class="ltr:-scale-x-100">
                            {{ __('website.contact.send') }}
                        </button>
                    </div>
                    <div aria-live="polite">
                        @if ($sent)
                            <p role="status" class="rounded-lg border border-green-200 bg-green-50 p-3 text-green-900">{{ __('website.contact.sent') }}</p>
                        @endif

                        @error('submission')
                            <p class="text-sm text-site-red">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </form>
        </section>
    </div>
</div>
