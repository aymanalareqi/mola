<?php

namespace App\Policies;

use App\Models\Admin;

class LegalContentPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->update($admin) || $admin->checkPermissionTo('View:LegalDocument', Admin::GUARD);
    }

    public function view(Admin $admin): bool
    {
        return $this->viewAny($admin);
    }

    public function create(Admin $admin): bool
    {
        return $this->update($admin);
    }

    public function update(Admin $admin): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo('Update:LegalDocument', Admin::GUARD);
    }

    public function delete(Admin $admin): bool
    {
        return $this->update($admin);
    }

    public function reorder(Admin $admin): bool
    {
        return $this->update($admin);
    }
}
