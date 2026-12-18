<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\LibraryItem;

class LibraryItemPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:LibraryItem');
    }

    public function view(Admin $admin, LibraryItem $record): bool
    {
        return $this->allows($admin, 'View:LibraryItem');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:LibraryItem');
    }

    public function update(Admin $admin, LibraryItem $record): bool
    {
        return $this->allows($admin, 'Update:LibraryItem');
    }

    public function delete(Admin $admin, LibraryItem $record): bool
    {
        return $this->allows($admin, 'Delete:LibraryItem');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
