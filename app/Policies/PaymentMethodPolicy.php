<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\PaymentMethod;

class PaymentMethodPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:PaymentMethod');
    }

    public function view(Admin $admin, PaymentMethod $method): bool
    {
        return $this->allows($admin, 'View:PaymentMethod');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:PaymentMethod');
    }

    public function update(Admin $admin, PaymentMethod $method): bool
    {
        return $this->allows($admin, 'Update:PaymentMethod');
    }

    public function delete(Admin $admin, PaymentMethod $method): bool
    {
        return $this->allows($admin, 'Delete:PaymentMethod') && ! $method->purchases()->exists();
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
