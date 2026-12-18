<?php

namespace App\Filament\Resources\Laws\Pages;

use App\Filament\Resources\Laws\LawResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditLaw extends EditRecord
{
    protected static string $resource = LawResource::class;

    protected function getHeaderActions(): array
    {
        return [ViewAction::make(), DeleteAction::make()];
    }
}
