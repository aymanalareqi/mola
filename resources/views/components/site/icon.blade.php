@props(['name'])

<span aria-hidden="true"
    {{ $attributes->class('inline-block shrink-0 bg-current mask-(--site-icon) mask-contain mask-center mask-no-repeat') }}
    style="--site-icon: url('{{ asset('images/mola/site/'.$name.'.svg') }}')"></span>
