<?php

namespace App\Mason\Ministry;

use App\Mason\MinistrySection;

final class NumberedListSection extends MinistrySection
{
    protected const string LAYOUT = 'numbered';

    protected const string LABEL = 'Numbered or bulleted list';

    public static function fromLines(string $value): string
    {
        $items = '';
        foreach (preg_split('/\R/u', $value) ?: [] as $line) {
            if (trim($line) !== '') {
                $items .= '<li><p>'.e($line).'</p></li>';
            }
        }

        return $items === '' ? '' : '<ol>'.$items.'</ol>';
    }
}
