<?php

namespace App\Filament\Resources\AwarenessMessages\Pages;

use App\Filament\Resources\AwarenessMessages\AwarenessMessageResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAwarenessMessage extends EditRecord
{
    protected static string $resource = AwarenessMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [ViewAction::make()];
    }
}
