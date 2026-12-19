<?php

namespace App\Filament\Resources\ElectronicServices\Pages;

use App\Filament\Resources\ElectronicServices\ElectronicServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditElectronicService extends EditRecord
{
    protected static string $resource = ElectronicServiceResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['request_fields'] = $this->getRecord()->requestFields();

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
