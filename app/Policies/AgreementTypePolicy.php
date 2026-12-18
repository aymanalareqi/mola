<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\AgreementType;

class AgreementTypePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:AgreementType');
    }

    public function view(Admin $admin, AgreementType $record): bool
    {
        return $this->allows($admin, 'View:AgreementType');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:AgreementType');
    }

    public function update(Admin $admin, AgreementType $record): bool
    {
        return $this->allows($admin, 'Update:AgreementType');
    }

    public function delete(Admin $admin, AgreementType $record): bool
    {
        return $this->allows($admin, 'Delete:AgreementType') && ! $record->legalDocuments()->exists();
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
