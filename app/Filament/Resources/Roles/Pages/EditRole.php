<?php

namespace App\Filament\Resources\Roles\Pages;

use App\Filament\Resources\Roles\RoleResource;
use App\Models\Admin;
use BezhanSalleh\FilamentShield\Resources\Roles\Pages\EditRole as ShieldEditRole;

class EditRole extends ShieldEditRole
{
    protected static string $resource = RoleResource::class;

    protected ?bool $hasDatabaseTransactions = true;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->data['guard_name'] = $data['guard_name'] = Admin::GUARD;
        $data = parent::mutateFormDataBeforeSave($data);
        RoleResource::authorizeRoleChanges($data['name'], $this->permissions);

        return $data;
    }
}
