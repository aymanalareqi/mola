<?php

namespace App\Policies;

use App\Models\Admin;

class AdminPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $admin->isSuperAdmin();
    }

    public function view(Admin $admin, Admin $record): bool
    {
        return $admin->isSuperAdmin();
    }

    public function create(Admin $admin): bool
    {
        return $admin->isSuperAdmin();
    }

    public function update(Admin $admin, Admin $record): bool
    {
        return $admin->isSuperAdmin()
            && (! $record->isSuperAdmin() || $admin->is($record));
    }

    public function delete(Admin $admin, Admin $record): bool
    {
        return $admin->isSuperAdmin() && ! $record->isSuperAdmin();
    }

    public function changePassword(Admin $admin, Admin $record): bool
    {
        return $admin->isSuperAdmin() && ! $record->isSuperAdmin();
    }
}
