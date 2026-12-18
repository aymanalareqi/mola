<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\LibraryCategory;

class LibraryCategoryPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:LibraryCategory');
    }

    public function view(Admin $admin, LibraryCategory $record): bool
    {
        return $this->allows($admin, 'View:LibraryCategory');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:LibraryCategory');
    }

    public function update(Admin $admin, LibraryCategory $record): bool
    {
        return $this->allows($admin, 'Update:LibraryCategory');
    }

    public function delete(Admin $admin, LibraryCategory $record): bool
    {
        return $this->allows($admin, 'Delete:LibraryCategory') && ! $record->items()->exists();
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
