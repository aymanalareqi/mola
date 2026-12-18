<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\ContentPage;

class ContentPagePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:ContentPage');
    }

    public function view(Admin $admin, ContentPage $page): bool
    {
        return $this->allows($admin, 'View:ContentPage');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:ContentPage');
    }

    public function update(Admin $admin, ContentPage $page): bool
    {
        return $this->allows($admin, 'Update:ContentPage');
    }

    public function reorder(Admin $admin): bool
    {
        return $this->allows($admin, 'Update:ContentPage');
    }

    public function delete(Admin $admin, ContentPage $page): bool
    {
        return $this->allows($admin, 'Delete:ContentPage');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
