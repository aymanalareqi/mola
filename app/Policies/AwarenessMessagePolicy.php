<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\AwarenessMessage;

class AwarenessMessagePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:AwarenessMessage');
    }

    public function view(Admin $admin, AwarenessMessage $message): bool
    {
        return $this->allows($admin, 'View:AwarenessMessage');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:AwarenessMessage');
    }

    public function update(Admin $admin, AwarenessMessage $message): bool
    {
        return $this->allows($admin, 'Update:AwarenessMessage');
    }

    public function delete(Admin $admin, AwarenessMessage $message): bool
    {
        return $this->allows($admin, 'Delete:AwarenessMessage');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
