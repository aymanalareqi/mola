<?php

namespace App\Mason\Ministry;

use App\Mason\MinistrySection;

final class EmptyStateSection extends MinistrySection
{
    protected const string LAYOUT = 'empty';

    protected const string LABEL = 'Empty state';
}
