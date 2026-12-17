<?php

namespace App\Filament\Resources\MinistryOverview\Pages;

use App\Filament\Resources\MinistryOverview\MinistryOverviewResource;
use App\Models\ContentPage;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

/** @property ContentPage $record */
class EditMinistryOverview extends EditRecord
{
    protected static string $resource = MinistryOverviewResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['content'] = $this->record->masonContent();

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
