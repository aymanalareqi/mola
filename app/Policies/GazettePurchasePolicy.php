<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\GazettePurchase;

class GazettePurchasePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:GazettePurchase');
    }

    public function view(Admin $admin, GazettePurchase $purchase): bool
    {
        return $this->allows($admin, 'View:GazettePurchase');
    }

    public function update(Admin $admin, GazettePurchase $purchase): bool
    {
        return $this->allows($admin, 'Update:GazettePurchase');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
