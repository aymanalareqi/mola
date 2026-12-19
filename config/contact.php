<?php

return [
    'email' => 'media@mola-yemen.org',
    'phones' => [
        '+9672260551' => '+967 2 260551',
        '+967718661044' => '+967 718661044',
    ],
    'map_url' => 'https://www.google.com/maps/search/?'.http_build_query([
        'api' => 1,
        'query' => 'وزارة الشؤون القانونية، المعلا، عدن',
    ]),
    'social' => [
        'facebook' => ['name' => 'Facebook', 'url' => env('CONTACT_FACEBOOK_URL')],
        'youtube' => ['name' => 'YouTube', 'url' => env('CONTACT_YOUTUBE_URL')],
        'instagram' => ['name' => 'Instagram', 'url' => env('CONTACT_INSTAGRAM_URL')],
        'linkedin' => ['name' => 'LinkedIn', 'url' => env('CONTACT_LINKEDIN_URL')],
        'whatsapp' => ['name' => 'WhatsApp', 'url' => env('CONTACT_WHATSAPP_URL')],
        'x' => ['name' => 'X', 'url' => env('CONTACT_X_URL', 'https://x.com/mola_yemen')],
        'telegram' => ['name' => 'Telegram', 'url' => env('CONTACT_TELEGRAM_URL')],
    ],
];
