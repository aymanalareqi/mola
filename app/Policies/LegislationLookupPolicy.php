<?php

namespace App\Policies;

use App\Enums\LegalCatalog;
use App\Models\Admin;
use App\Models\LegislationCategory;
use App\Models\LegislationDocumentType;

abstract class LegislationLookupPolicy
{
    protected const array SUBJECTS = [];

    /** @return list<LegalCatalog> */
    public static function catalogs(): array
    {
        return array_map(LegalCatalog::from(...), array_keys(static::SUBJECTS));
    }

    /** @return array<string, string> */
    public static function permissionLabels(): array
    {
        $permissions = [];
        foreach (static::SUBJECTS as [$subject, $label]) {
            foreach (['ViewAny' => 'List', 'View' => 'View', 'Create' => 'Create', 'Update' => 'Edit', 'Delete' => 'Delete'] as $action => $verb) {
                $permissions["{$action}:{$subject}"] = "{$verb} {$label}";
            }
        }

        return $permissions;
    }

    public function viewCatalog(Admin $admin, LegalCatalog $catalog): bool
    {
        return $this->allows($admin, 'ViewAny', $catalog);
    }

    public function createForCatalog(Admin $admin, LegalCatalog $catalog): bool
    {
        return $this->allows($admin, 'Create', $catalog);
    }

    public function viewAny(Admin $admin): bool
    {
        return array_any(static::catalogs(), fn (LegalCatalog $catalog): bool => $this->viewCatalog($admin, $catalog));
    }

    public function create(Admin $admin): bool
    {
        return array_any(static::catalogs(), fn (LegalCatalog $catalog): bool => $this->createForCatalog($admin, $catalog));
    }

    public function view(Admin $admin, LegislationCategory|LegislationDocumentType $record): bool
    {
        return $this->allows($admin, 'View', $record->catalog);
    }

    public function update(Admin $admin, LegislationCategory|LegislationDocumentType $record): bool
    {
        return $this->allows($admin, 'Update', $record->catalog);
    }

    public function delete(Admin $admin, LegislationCategory|LegislationDocumentType $record): bool
    {
        return $this->allows($admin, 'Delete', $record->catalog) && ! $record->legalDocuments()->exists();
    }

    private function allows(Admin $admin, string $ability, LegalCatalog $catalog): bool
    {
        $subject = static::SUBJECTS[$catalog->value][0] ?? null;

        return $subject !== null && ($admin->isSuperAdmin() || $admin->checkPermissionTo("{$ability}:{$subject}", Admin::GUARD));
    }
}
