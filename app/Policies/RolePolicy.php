<?php

namespace App\Policies;

use App\Models\Admin;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:Role');
    }

    public function view(Admin $admin, Role $role): bool
    {
        return $role->guard_name === Admin::GUARD && $this->allows($admin, 'View:Role');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:Role');
    }

    public function update(Admin $admin, Role $role): bool
    {
        return $this->canManage($admin, $role, 'Update:Role');
    }

    public function delete(Admin $admin, Role $role): bool
    {
        return $this->canManage($admin, $role, 'Delete:Role');
    }

    public function deleteAny(Admin $admin): bool
    {
        return false;
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }

    private function canManage(Admin $admin, Role $role, string $permission): bool
    {
        return $role->guard_name === Admin::GUARD
            && $role->name !== Admin::SUPER_ADMIN_ROLE
            && $this->allows($admin, $permission)
            && ($admin->isSuperAdmin() || $role->permissions->every(
                fn (Permission $permission): bool => $admin->checkPermissionTo($permission, Admin::GUARD),
            ));
    }
}
