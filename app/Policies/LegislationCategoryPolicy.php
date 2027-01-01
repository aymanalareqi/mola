<?php

namespace App\Policies;

class LegislationCategoryPolicy extends LegislationLookupPolicy
{
    protected const array SUBJECTS = [
        'laws' => ['LawCategory', 'law categories'],
        'agreements' => ['AgreementCategory', 'agreement categories'],
        'treaties' => ['TreatyCategory', 'treaty categories'],
        'decisions' => ['DecisionCategory', 'decision categories'],
    ];
}
