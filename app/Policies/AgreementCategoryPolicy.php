<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\AgreementCategory;

class AgreementCategoryPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:AgreementCategory');
    }

    public function view(Admin $admin, AgreementCategory $record): bool
    {
        return $this->allows($admin, 'View:AgreementCategory');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:AgreementCategory');
    }

    public function update(Admin $admin, AgreementCategory $record): bool
    {
        return $this->allows($admin, 'Update:AgreementCategory');
    }

    public function delete(Admin $admin, AgreementCategory $record): bool
    {
        return $this->allows($admin, 'Delete:AgreementCategory') && ! $record->legalDocuments()->exists();
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
