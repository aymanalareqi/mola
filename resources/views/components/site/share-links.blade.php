@props(['url', 'alignStart' => false, 'label' => null])

@php
    $url = rawurlencode($url);
    $channels = [
        'facebook' => ['Facebook', "https://www.facebook.com/sharer/sharer.php?u={$url}"],
        'telegram' => ['Telegram', "https://t.me/share/url?url={$url}"],
        'linkedin' => ['LinkedIn', "https://www.linkedin.com/sharing/share-offsite/?url={$url}"],
        'whatsapp' => ['WhatsApp', "https://wa.me/?text={$url}"],
        'x' => ['X', "https://twitter.com/intent/tweet?url={$url}"],
    ];
@endphp

<div @class(['mt-8 flex flex-wrap items-center gap-3', 'justify-center' => ! $alignStart, 'justify-start' => $alignStart])>
    <span @class(['font-medium text-site-night', 'me-1 text-base' => filled($label), 'text-sm' => blank($label)])>{{ $label ?? __('website.share') }}</span>
    @foreach ($channels as $icon => [$platform, $link])
        <a href="{{ $link }}" target="_blank" rel="noopener noreferrer" aria-label="{{ __('website.share_on', ['platform' => $platform]) }}" class="grid size-9 place-items-center rounded-[10px] bg-[#ede2cd] hover:bg-site-gold/50 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-site-red">
            <x-site.icon :name="'contact/'.$icon"
                :class="in_array($icon, ['facebook', 'whatsapp'], true) ? 'size-[17px] text-[#b52630]' : 'size-[17px] text-site-red'" />
        </a>
    @endforeach
</div>
