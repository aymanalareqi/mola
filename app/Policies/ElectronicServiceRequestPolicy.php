<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\ElectronicServiceRequest;

class ElectronicServiceRequestPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo('ViewAny:ElectronicServiceRequest', Admin::GUARD);
    }

    public function view(Admin $admin, ElectronicServiceRequest $record): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo('View:ElectronicServiceRequest', Admin::GUARD);
    }

    public function update(Admin $admin, ElectronicServiceRequest $record): bool
    {
        return $this->view($admin, $record)
            && ($admin->isSuperAdmin() || $admin->checkPermissionTo('Update:ElectronicServiceRequest', Admin::GUARD));
    }
}
