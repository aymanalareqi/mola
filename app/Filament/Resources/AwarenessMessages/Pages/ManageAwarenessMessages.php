<?php

namespace App\Filament\Resources\AwarenessMessages\Pages;

use Alareqi\FilamentTranslatableFields\Concerns\InteractsWithTranslatableColumns;
use App\Filament\Resources\AwarenessMessages\AwarenessMessageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAwarenessMessages extends ManageRecords
{
    use InteractsWithTranslatableColumns;

    protected static string $resource = AwarenessMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
