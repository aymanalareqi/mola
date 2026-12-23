<?php

namespace App\Filament\Resources\ElectronicServices\Pages;

use App\Filament\Resources\ElectronicServices\ElectronicServiceResource;
use App\Models\ElectronicService;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditElectronicService extends EditRecord
{
    protected static string $resource = ElectronicServiceResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        /** @var ElectronicService $service */
        $service = $this->getRecord();
        $data['request_fields'] = $service->requestFields();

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
