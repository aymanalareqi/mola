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
    case Decisions = 'decisions';

    public function label(): string
    {
        return match ($this) {
            self::Laws => __('Laws in force'),
            self::Regulations => __('Regulations'),
            self::Agreements => __('Agreements'),
            self::Treaties => __('Treaties'),
            self::Decisions => __('Decisions concerning Yemen'),
        };
    }

    /** @return list<string> */
    public function searchFields(): array
    {
        return match ($this) {
            self::Agreements, self::Treaties => ['title', 'summary', 'subject'],
            self::Decisions => ['title', 'summary', 'decision_text'],
            default => ['title', 'summary'],
        };
    }

    public function informationLabel(): string
    {
        return match ($this) {
            self::Decisions => __('Decision information'),
            self::Regulations => __('Regulation information'),
            self::Laws => __('Law information'),
            self::Agreements => __('Agreement information'),
            self::Treaties => __('Treaty information'),
        };
    }

    public function numberLabel(): string
    {
        return match ($this) {
            self::Decisions => __('Decision number'),
            self::Regulations => __('Regulation number'),
            self::Laws => __('Law number'),
            self::Agreements => __('Agreement number'),
            self::Treaties => __('Treaty number'),
        };
    }

    public function categoryLabel(): string
    {
        return match ($this) {
            self::Decisions => __('Decision category'),
            self::Regulations => __('Regulation type'),
            self::Laws => __('Law category'),
            self::Agreements => __('Agreement category'),
            self::Treaties => __('Treaty category'),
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
