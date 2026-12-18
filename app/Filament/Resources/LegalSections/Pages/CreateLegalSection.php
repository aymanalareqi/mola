<?php

namespace App\Filament\Resources\LegalSections\Pages;

use App\Filament\Resources\LegalSections\LegalSectionResource;
use App\Models\LegalDocument;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateLegalSection extends CreateRecord
{
    protected static string $resource = LegalSectionResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $parent = $this->getParentRecord();
        $document = $parent instanceof LegalDocument
            ? $parent
            : LegalDocument::query()->where('slug', LegalDocument::CONSTITUTION)->firstOrFail();

        return $document->sections()->create([
            ...$data,
            'sort_order' => (int) $document->sections()->max('sort_order') + 1,
        ]);
    }
}
