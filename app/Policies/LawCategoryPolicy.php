<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\LawCategory;

class LawCategoryPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:LawCategory');
    }

    public function view(Admin $admin, LawCategory $record): bool
    {
        return $this->allows($admin, 'View:LawCategory');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:LawCategory');
    }

    public function update(Admin $admin, LawCategory $record): bool
    {
        return $this->allows($admin, 'Update:LawCategory');
    }

    public function delete(Admin $admin, LawCategory $record): bool
    {
        return $this->allows($admin, 'Delete:LawCategory') && ! $record->legalDocuments()->exists();
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
