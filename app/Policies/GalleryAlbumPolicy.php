<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\GalleryAlbum;

class GalleryAlbumPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:GalleryAlbum');
    }

    public function view(Admin $admin, GalleryAlbum $record): bool
    {
        return $this->allows($admin, 'View:GalleryAlbum');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:GalleryAlbum');
    }

    public function update(Admin $admin, GalleryAlbum $record): bool
    {
        return $this->allows($admin, 'Update:GalleryAlbum');
    }

    public function delete(Admin $admin, GalleryAlbum $record): bool
    {
        return $this->allows($admin, 'Delete:GalleryAlbum');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
