<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Event;

class EventPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:Event');
    }

    public function view(Admin $admin, Event $event): bool
    {
        return $this->allows($admin, 'View:Event');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:Event');
    }

    public function update(Admin $admin, Event $event): bool
    {
        return $this->allows($admin, 'Update:Event');
    }

    public function delete(Admin $admin, Event $event): bool
    {
        return $this->allows($admin, 'Delete:Event');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
