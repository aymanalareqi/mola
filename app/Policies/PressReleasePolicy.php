<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\PressRelease;

class PressReleasePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:PressRelease');
    }

    public function view(Admin $admin, PressRelease $record): bool
    {
        return $this->allows($admin, 'View:PressRelease');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:PressRelease');
    }

    public function update(Admin $admin, PressRelease $record): bool
    {
        return $this->allows($admin, 'Update:PressRelease');
    }

    public function delete(Admin $admin, PressRelease $record): bool
    {
        return $this->allows($admin, 'Delete:PressRelease');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
