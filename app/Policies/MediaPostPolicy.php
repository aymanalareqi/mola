<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\MediaPost;

class MediaPostPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:MediaPost');
    }

    public function view(Admin $admin, MediaPost $article): bool
    {
        return $this->allows($admin, 'View:MediaPost');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:MediaPost');
    }

    public function update(Admin $admin, MediaPost $article): bool
    {
        return $this->allows($admin, 'Update:MediaPost');
    }

    public function delete(Admin $admin, MediaPost $article): bool
    {
        return $this->allows($admin, 'Delete:MediaPost');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
