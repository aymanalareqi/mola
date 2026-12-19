<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\GazetteIssue;

class GazetteIssuePolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $this->allows($admin, 'ViewAny:GazetteIssue');
    }

    public function view(Admin $admin, GazetteIssue $issue): bool
    {
        return $this->allows($admin, 'View:GazetteIssue');
    }

    public function create(Admin $admin): bool
    {
        return $this->allows($admin, 'Create:GazetteIssue');
    }

    public function update(Admin $admin, GazetteIssue $issue): bool
    {
        return $this->allows($admin, 'Update:GazetteIssue');
    }

    public function delete(Admin $admin, GazetteIssue $issue): bool
    {
        return $this->allows($admin, 'Delete:GazetteIssue') && ! $issue->purchases()->exists();
    }

    private function allows(Admin $admin, string $permission): bool
    {
        return $admin->isSuperAdmin() || $admin->checkPermissionTo($permission, Admin::GUARD);
    }
}
