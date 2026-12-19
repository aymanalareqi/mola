<?php

namespace App\Support;

final class YouTube
{
    public const string YOUTUBE_ID_PATTERN = '/\A[A-Za-z0-9_-]{11}\z/';

    public static function embedUrl(mixed $id): ?string
    {
        return is_string($id) && preg_match(self::YOUTUBE_ID_PATTERN, $id) === 1
            ? 'https://www.youtube.com/embed/'.$id.'?playsinline=1'
            : null;
    }

    public static function thumbnailUrl(?string $source): ?string
    {
        $id = self::extractId($source);

        return $id === null ? null : 'https://i.ytimg.com/vi/'.$id.'/hqdefault.jpg';
    }

    public static function extractId(?string $value): ?string
    {
        $value = trim($value ?? '');

        if ($value === '' || strlen($value) > 2048) {
            return null;
        }

        if (preg_match(self::YOUTUBE_ID_PATTERN, $value) === 1) {
            return $value;
        }

        $url = parse_url(str_contains($value, '://') ? $value : 'https://'.$value);

        if ($url === false || ! in_array(strtolower($url['scheme'] ?? ''), ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower($url['host'] ?? '');
        $path = $url['path'] ?? '';
        $id = null;

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $id = ltrim($path, '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'music.youtube.com', 'www.youtube-nocookie.com'], true)) {
            if ($path === '/watch') {
                parse_str($url['query'] ?? '', $query);
                $id = $query['v'] ?? null;
            } elseif (preg_match('~\A/(?:shorts|live|embed)/([^/]+)/?\z~', $path, $matches) === 1) {
                $id = $matches[1];
            }
        }

        return is_string($id) && preg_match(self::YOUTUBE_ID_PATTERN, $id) === 1 ? $id : null;
    }
}
