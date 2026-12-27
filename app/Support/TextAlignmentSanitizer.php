<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\Visitor\AttributeSanitizer\AttributeSanitizerInterface;

final class TextAlignmentSanitizer implements AttributeSanitizerInterface
{
    public function getSupportedElements(): array
    {
        return ['p', 'h2', 'h3'];
    }

    public function getSupportedAttributes(): array
    {
        return ['style'];
    }

    public function sanitizeAttribute(string $element, string $attribute, string $value, HtmlSanitizerConfig $config): ?string
    {
        return preg_match('/\Atext-align:\s*(start|center|end|justify);?\z/', trim($value), $matches)
            ? 'text-align: '.$matches[1]
            : null;
    }
}
