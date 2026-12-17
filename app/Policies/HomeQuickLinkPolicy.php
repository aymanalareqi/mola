<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\HomeQuickLink;

class HomeQuickLinkPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:HomeQuickLink');
    }

    public function view(Admin $admin, HomeQuickLink $link): bool
    {
        return $this->allows($admin, 'View:HomeQuickLink');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:HomeQuickLink');
    }

    public function update(Admin $admin, HomeQuickLink $link): bool
    {
        return $this->allows($admin, 'Update:HomeQuickLink');
    }

    public function delete(Admin $admin, HomeQuickLink $link): bool
    {
        return $this->allows($admin, 'Delete:HomeQuickLink');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
