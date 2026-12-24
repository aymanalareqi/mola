<?php

namespace App\Filament\Resources\Publications\Pages;

use App\Enums\PublicationType;
use App\Filament\Resources\Publications\PublicationResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePublication extends CreateRecord
{
    protected static string $resource = PublicationResource::class;

    protected function afterFill(): void
    {
        $requestedType = request()->query('type');
        $type = is_string($requestedType) ? PublicationType::tryFrom($requestedType) : null;

        $this->data['type'] = ($type ?? PublicationType::Research)->value;
    }

    protected function preserveFormDataWhenCreatingAnother(array $data): array
    {
        return ['type' => $data['type'] ?? PublicationType::Research->value];
    }
}
