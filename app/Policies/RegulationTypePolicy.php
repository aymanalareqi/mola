<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\RegulationType;

class RegulationTypePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:RegulationType');
    }

    public function view(Admin $admin, RegulationType $record): bool
    {
        return $this->allows($admin, 'View:RegulationType');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:RegulationType');
    }

    public function update(Admin $admin, RegulationType $record): bool
    {
        return $this->allows($admin, 'Update:RegulationType');
    }

    public function delete(Admin $admin, RegulationType $record): bool
    {
        return $this->allows($admin, 'Delete:RegulationType') && ! $record->legalDocuments()->exists();
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
