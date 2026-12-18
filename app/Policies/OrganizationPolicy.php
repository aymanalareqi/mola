<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Organization;

class OrganizationPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:Organization');
    }

    public function view(Admin $admin, Organization $record): bool
    {
        return $this->allows($admin, 'View:Organization');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:Organization');
    }

    public function update(Admin $admin, Organization $record): bool
    {
        return $this->allows($admin, 'Update:Organization');
    }

    public function delete(Admin $admin, Organization $record): bool
    {
        return $this->allows($admin, 'Delete:Organization')
            && ! $record->legalDocuments()->exists()
            && ! $record->documentsAsParty()->exists();
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
