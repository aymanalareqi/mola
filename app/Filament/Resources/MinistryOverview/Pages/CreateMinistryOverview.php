<?php

namespace App\Filament\Resources\MinistryOverview\Pages;

use App\Filament\Resources\MinistryOverview\MinistryOverviewResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMinistryOverview extends CreateRecord
{
    protected static string $resource = MinistryOverviewResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (filled($data['preset'] ?? null)) {
            $data['slug'] = $data['preset'];
        }
        unset($data['preset']);

        $data['sort_order'] = (int) MinistryOverviewResource::getEloquentQuery()->max('sort_order') + 1;

        return $data;
    }
}
