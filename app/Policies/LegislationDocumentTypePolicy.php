<?php

namespace App\Policies;

class LegislationDocumentTypePolicy extends LegislationLookupPolicy
{
    protected const array SUBJECTS = [
        'regulations' => ['RegulationType', 'regulation types'],
        'agreements' => ['AgreementType', 'agreement types'],
        'treaties' => ['TreatyType', 'treaty types'],
    ];
}
