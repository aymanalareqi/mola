<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\HomeSlide;

class HomeSlidePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:HomeSlide');
    }

    public function view(Admin $admin, HomeSlide $slide): bool
    {
        return $this->allows($admin, 'View:HomeSlide');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:HomeSlide');
    }

    public function update(Admin $admin, HomeSlide $slide): bool
    {
        return $this->allows($admin, 'Update:HomeSlide');
    }

    public function delete(Admin $admin, HomeSlide $slide): bool
    {
        return $this->allows($admin, 'Delete:HomeSlide');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
