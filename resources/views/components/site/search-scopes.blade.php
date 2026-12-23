@use(App\Http\Controllers\PublicSearchController)
@props(['scope'])

<fieldset class="min-w-0">
    <legend class="sr-only">{{ __('website.search.scope') }}</legend>
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 sm:gap-x-4">
        @foreach (PublicSearchController::SCOPES as $option)
            @unless ($loop->first)
                <span aria-hidden="true" class="text-site-muted">•</span>
            @endunless
            <label class="inline-flex min-h-6 cursor-pointer items-center">
                <input type="radio" name="scope" value="{{ $option }}" @checked($scope === $option)
                    class="peer sr-only">
                <span class="rounded-sm font-medium text-site-muted underline-offset-4 hover:text-site-red peer-checked:text-site-red peer-checked:underline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-4 peer-focus-visible:outline-site-red">
                    {{ __('website.search.scopes.'.$option) }}
                </span>
            </label>
        @endforeach
    </div>
</fieldset>
