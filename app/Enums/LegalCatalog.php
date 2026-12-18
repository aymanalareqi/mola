<?php

namespace App\Enums;

use App\Models\AgreementCategory;
use App\Models\LawCategory;
use App\Models\RegulationType;

enum LegalCatalog: string
{
    case Laws = 'laws';
    case Regulations = 'regulations';
    case Agreements = 'agreements';

    public function categoryColumn(): string
    {
        return match ($this) {
            self::Laws => 'law_category_id',
            self::Regulations => 'regulation_type_id',
            self::Agreements => 'agreement_category_id',
        };
    }

    public function categoryRelationship(): string
    {
        return match ($this) {
            self::Laws => 'lawCategory',
            self::Regulations => 'regulationType',
            self::Agreements => 'agreementCategory',
        };
    }

    /** @return class-string<AgreementCategory>|class-string<LawCategory>|class-string<RegulationType> */
    public function categoryModel(): string
    {
        return match ($this) {
            self::Laws => LawCategory::class,
            self::Regulations => RegulationType::class,
            self::Agreements => AgreementCategory::class,
        };
    }
}
