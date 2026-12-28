<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

final class MediaContent
{
    public const array LINK_SCHEMES = ['https', 'http', 'mailto', 'tel'];

    public static function isRichText(string $value): bool
    {
        // The editor emits block elements. Older translations contain plain text,
        // including literal angle brackets and newline-separated paragraphs.
        return (bool) preg_match('/^\s*<(?:p|h[1-6]|ul|ol|blockquote|div)\b/i', $value);
    }

    public static function html(string $value): string
    {
        if (! self::isRichText($value)) {
            return '<p>'.str_replace(["\r\n", "\r", "\n"], '<br>', e($value)).'</p>';
        }

        return self::sanitizer()->sanitize($value);
    }

    public static function render(string $value): HtmlString
    {
        return new HtmlString('<div class="media-content" dir="auto">'.self::html($value).'</div>');
    }

    public static function fromEditor(?string $value): ?string
    {
        $html = self::sanitizer()->sanitize($value ?? '');

        return filled(self::plainText($html)) ? $html : null;
    }

    public static function text(string $value): string
    {
        return self::plainText(self::html($value));
    }

    public static function copyText(string $value): string
    {
        if (! self::isRichText($value)) {
            return $value;
        }

        // List markers are drawn by the browser and are absent from textContent.
        $document = new DOMDocument;
        $document->loadHTML('<meta charset="utf-8"><body>'.self::html($value).'</body>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);

        return trim(preg_replace('/\n[ \t\r\n]*/u', "\n", self::readBlocks($document)) ?? '');
    }

    private static function readBlocks(DOMNode $node): string
    {
        $text = '';
        $start = $node instanceof DOMElement ? $node->getAttribute('start') : '';
        $number = is_numeric($start) ? (int) $start : 1;

        foreach ($node->childNodes as $child) {
            if ($child instanceof DOMText) {
                $text .= $child->data;
            } elseif ($child instanceof DOMElement) {
                $content = self::readBlocks($child);
                $text .= match ($child->tagName) {
                    'li' => "\n".($node->nodeName === 'ol' ? $number++.'. ' : '• ').$content."\n",
                    'p', 'br', 'h2', 'h3', 'blockquote' => $content."\n",
                    default => $content,
                };
            }
        }

        return $text;
    }

    private static function plainText(string $html): string
    {
        $html = preg_replace('~<br\s*/?>|</(?:p|h2|h3|li|blockquote)>~i', ' ', $html);

        return Str::squish(html_entity_decode(strip_tags($html ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    private static function sanitizer(): HtmlSanitizer
    {
        static $sanitizer;

        if (isset($sanitizer)) {
            return $sanitizer;
        }

        $config = (new HtmlSanitizerConfig)
            ->withMaxInputLength(-1)
            ->allowElement('p', ['style'])
            ->allowElement('h2', ['style'])
            ->allowElement('h3', ['style'])
            ->withAttributeSanitizer(new TextAlignmentSanitizer)
            ->allowElement('br')
            ->allowElement('strong')->allowElement('b')
            ->allowElement('em')->allowElement('i')->allowElement('u')
            ->allowElement('blockquote')
            ->allowElement('ul')->allowElement('ol', ['start'])->allowElement('li')
            ->allowElement('a', ['href', 'target'])
            ->allowLinkSchemes(self::LINK_SCHEMES)->allowRelativeLinks()
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->blockElement('div')->blockElement('span');

        return $sanitizer = new HtmlSanitizer($config);
    }
}
