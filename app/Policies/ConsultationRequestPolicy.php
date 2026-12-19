<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\ConsultationRequest;

class ConsultationRequestPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo('ViewAny:ConsultationRequest', Admin::GUARD);
    }

    public function view(Admin $admin, ConsultationRequest $record): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo('View:ConsultationRequest', Admin::GUARD);
    }

    public function update(Admin $admin, ConsultationRequest $record): bool
    {
        return $this->view($admin, $record)
            && ($admin->isSuperAdmin() || $admin->checkPermissionTo('Update:ConsultationRequest', Admin::GUARD));
    }
}
