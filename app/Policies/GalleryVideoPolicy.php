<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\GalleryVideo;

class GalleryVideoPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:GalleryVideo');
    }

    public function view(Admin $admin, GalleryVideo $record): bool
    {
        return $this->allows($admin, 'View:GalleryVideo');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:GalleryVideo');
    }

    public function update(Admin $admin, GalleryVideo $record): bool
    {
        return $this->allows($admin, 'Update:GalleryVideo');
    }

    public function delete(Admin $admin, GalleryVideo $record): bool
    {
        return $this->allows($admin, 'Delete:GalleryVideo');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
