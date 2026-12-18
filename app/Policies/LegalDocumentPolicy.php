<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\LegalDocument;

class LegalDocumentPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:LegalDocument');
    }

    public function view(Admin $admin, LegalDocument $document): bool
    {
        return $this->allows($admin, 'View:LegalDocument');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:LegalDocument');
    }

    public function update(Admin $admin, LegalDocument $document): bool
    {
        return $this->allows($admin, 'Update:LegalDocument');
    }

    public function delete(Admin $admin, LegalDocument $document): bool
    {
        return $this->allows($admin, 'Delete:LegalDocument');
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
