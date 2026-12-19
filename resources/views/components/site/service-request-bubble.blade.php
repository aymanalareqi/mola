@props(['message', 'sentAt', 'staff' => false])

<li @class([
    'w-fit min-w-0 max-w-[90%] rounded-2xl px-4 py-3 sm:max-w-[75%]',
    'justify-self-start bg-[#ffe5c5]' => ! $staff,
    'justify-self-end border border-site-border bg-white' => $staff,
])>
    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
        <span class="text-sm font-semibold">{{ __($staff ? 'website.consultation.ministry' : 'website.consultation.you') }}</span>
        <time datetime="{{ $sentAt->toISOString() }}" class="text-xs text-site-muted">{{ $sentAt->translatedFormat('d M Y · H:i') }}</time>
    </div>
    <p dir="auto" class="mt-1.5 wrap-break-word whitespace-pre-wrap">{{ $message }}</p>
</li>
