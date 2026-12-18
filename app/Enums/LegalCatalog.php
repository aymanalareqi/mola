<?php

namespace App\Enums;

use App\Models\LegislationCategory;
use App\Models\LegislationDocumentType;

enum LegalCatalog: string
{
    case Laws = 'laws';
    case Regulations = 'regulations';
    case Agreements = 'agreements';
    case Treaties = 'treaties';

    public function label(): string
    {
        return match ($this) {
            self::Laws => __('Laws in force'),
            self::Regulations => __('Regulations'),
            self::Agreements => __('Agreements'),
            self::Treaties => __('Treaties'),
        };
    }

    public function categoryColumn(): string
    {
        return $this === self::Regulations ? 'document_type_id' : 'category_id';
    }

    public function categoryRelationship(): string
    {
        return $this === self::Regulations ? 'documentType' : 'category';
    }

    /** @return class-string<LegislationCategory|LegislationDocumentType> */
    public function categoryModel(): string
    {
        return $this === self::Regulations ? LegislationDocumentType::class : LegislationCategory::class;
    }

    public function isInternationalInstrument(): bool
    {
        return $this === self::Agreements || $this === self::Treaties;
    }

    public function typeColumn(): string
    {
        return $this->isInternationalInstrument() ? 'document_type_id' : $this->categoryColumn();
    }

    public function typeRelationship(): string
    {
        return $this->isInternationalInstrument() ? 'documentType' : $this->categoryRelationship();
    }

    /** @return class-string<LegislationCategory|LegislationDocumentType> */
    public function typeModel(): string
    {
        return $this->isInternationalInstrument() ? LegislationDocumentType::class : $this->categoryModel();
    }
}
