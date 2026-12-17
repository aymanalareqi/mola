<?php

namespace App\Filament\Resources\Admins\Pages;

use App\Filament\Actions\ChangeAdminPassword;
use App\Filament\Resources\Admins\AdminResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAdmin extends EditRecord
{
    protected static string $resource = AdminResource::class;

    protected ?bool $hasDatabaseTransactions = true;

    protected function getHeaderActions(): array
    {
        return [
            ChangeAdminPassword::make(),
            DeleteAction::make(),
        ];
    }
}
