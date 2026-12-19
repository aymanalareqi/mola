<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\ElectronicService;
use App\Models\ElectronicServiceRequest;

class ElectronicServicePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:ElectronicService');
    }

    public function view(Admin $admin, ElectronicService $service): bool
    {
        return $this->allows($admin, 'View:ElectronicService');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:ElectronicService');
    }

    public function update(Admin $admin, ElectronicService $service): bool
    {
        return $this->allows($admin, 'Update:ElectronicService');
    }

    public function reorder(Admin $admin): bool
    {
        return $this->allows($admin, 'Update:ElectronicService');
    }

    public function delete(Admin $admin, ElectronicService $service): bool
    {
        return ! $service->isConsultation()
            && $this->allows($admin, 'Delete:ElectronicService')
            && ! ElectronicServiceRequest::query()->whereBelongsTo($service, 'service')->exists();
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
