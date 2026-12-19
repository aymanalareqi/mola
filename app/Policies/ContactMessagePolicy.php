<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\ContactMessage;

class ContactMessagePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:ContactMessage');
    }

    public function view(Admin $admin, ContactMessage $record): bool
    {
        return $this->allows($admin, 'View:ContactMessage');
    }

    public function update(Admin $admin, ContactMessage $record): bool
    {
        return $this->allows($admin, 'Update:ContactMessage') && $this->view($admin, $record);
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
