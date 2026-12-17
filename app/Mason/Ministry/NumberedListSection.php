<?php

namespace App\Mason\Ministry;

use App\Mason\MinistrySection;

final class NumberedListSection extends MinistrySection
{
    protected const string LAYOUT = 'numbered';

    protected const string LABEL = 'Numbered list';
}
