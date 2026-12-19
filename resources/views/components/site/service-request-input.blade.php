@props(['field', 'name' => null, 'label', 'type' => 'text', 'limit' => null, 'required' => false, 'autocomplete' => null])

@php
    $name ??= $field;
    $id = 'service-request-'.str_replace('.', '-', $field);
    $previousValue = old($field);
    $value = is_scalar($previousValue) ? $previousValue : '';
    $inputClass = 'min-h-12 w-full min-w-0 rounded-xl border border-site-border bg-white px-3 py-2.5 focus-visible:outline-2 focus-visible:outline-site-red aria-invalid:border-site-red';
@endphp

<div {{ $attributes }}>
    <label for="{{ $id }}" class="mb-1.5 block font-medium">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="4" maxlength="{{ $limit }}" dir="auto" @required($required)
            @error($field) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror class="{{ $inputClass }}">{{ $value }}</textarea>
    @elseif ($type === 'pdf')
        <input id="{{ $id }}" name="{{ $name }}" type="file" accept=".pdf,application/pdf" @required($required)
            aria-describedby="{{ $id }}-hint @error($field) {{ $id }}-error @enderror"
            @error($field) aria-invalid="true" @enderror class="{{ $inputClass }}">
        <p id="{{ $id }}-hint" class="mt-1 text-sm text-site-muted">{{ __('website.service_requests.pdf_size') }}</p>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" maxlength="{{ $limit }}"
            dir="{{ in_array($type, ['email', 'tel'], true) ? 'ltr' : 'auto' }}"
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif @required($required)
            @error($field) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror class="{{ $inputClass }}">
    @endif
    @error($field)
        <p id="{{ $id }}-error" class="mt-1 text-sm text-site-red">{{ $message }}</p>
    @enderror
</div>
