<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Publication;

class PublicationPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:Publication');
    }

    public function view(Admin $admin, Publication $publication): bool
    {
        return $this->allows($admin, 'View:Publication');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:Publication');
    }

    public function update(Admin $admin, Publication $publication): bool
    {
        return $this->allows($admin, 'Update:Publication');
    }

    public function delete(Admin $admin, Publication $publication): bool
    {
        return $this->allows($admin, 'Delete:Publication');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
