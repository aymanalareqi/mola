@props(['field', 'label', 'type' => 'text', 'maxlength', 'required' => false, 'autocomplete' => null])

<div {{ $attributes }}>
    <label for="consultation-{{ $field }}" class="mb-1.5 block font-medium text-site-night">{{ $label }}</label>
    @php($inputClass = 'min-h-12 w-full min-w-0 rounded-xl border border-site-border bg-white px-3 py-2.5 text-base focus-visible:outline-2 focus-visible:outline-site-red aria-invalid:border-site-red')

    @if ($type === 'textarea')
        <textarea id="consultation-{{ $field }}" wire:model="{{ $field }}" maxlength="{{ $maxlength }}" dir="auto" rows="5"
            @required($required) @error($field) aria-invalid="true" aria-describedby="consultation-{{ $field }}-error" @enderror
            class="{{ $inputClass }}"></textarea>
    @else
        <input id="consultation-{{ $field }}" type="{{ $type }}" wire:model="{{ $field }}" maxlength="{{ $maxlength }}"
            dir="{{ in_array($type, ['email', 'tel'], true) ? 'ltr' : 'auto' }}"
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @required($required) @error($field) aria-invalid="true" aria-describedby="consultation-{{ $field }}-error" @enderror
            class="{{ $inputClass }}">
    @endif

    @error($field)
        <p id="consultation-{{ $field }}-error" class="mt-1 text-sm text-site-red">{{ $message }}</p>
    @enderror
</div>
