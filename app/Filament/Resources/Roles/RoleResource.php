<?php

namespace App\Filament\Resources\Roles;

use App\Filament\Resources\Roles\Pages\CreateRole;
use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\Pages\ViewRole;
use App\Models\Admin;
use BezhanSalleh\FilamentShield\Resources\Roles\RoleResource as ShieldRoleResource;
use Filament\Facades\Filament;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class RoleResource extends ShieldRoleResource
{
    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        $schema = parent::form($schema);
        $fields = $schema->getFlatFields(withHidden: true);
        ($fields['guard_name'] ?? null)?->default(Admin::GUARD)->hidden();
        ($fields['name'] ?? null)?->formatStateUsing(
            fn (?string $state, string $operation): ?string => $operation === 'view' && $state !== null
                ? self::getRoleLabel($state)
                : $state,
        );

        return $schema;
    }

    public static function table(Table $table): Table
    {
        $table = parent::table($table);
        $table->getColumn('guard_name')?->hidden();

        $name = $table->getColumn('name');

        if ($name instanceof TextColumn) {
            $name->formatStateUsing(fn (string $state): string => $state === Admin::SUPER_ADMIN_ROLE
                ? self::getRoleLabel($state)
                : Str::headline($state));
        }

        $permissionsCount = $table->getColumn('permissions_count');

        if ($permissionsCount instanceof TextColumn) {
            $permissionsCount->formatStateUsing(fn (int|string $state, Role $record): int|string => $record->name === Admin::SUPER_ADMIN_ROLE
                ? Lang::string('All')
                : $state);
        }

        return $table
            ->modifyQueryUsing(function (Builder $query): Builder {
                // Spatie resolves the users relationship from the guard on the query model.
                $query->getModel()->setAttribute('guard_name', Admin::GUARD);

                return $query->withCount('users as admins_count');
            })
            ->pushColumns([
                TextColumn::make('admins_count')
                    ->label(__('Admin count'))
                    ->badge()
                    ->color('primary')
                    ->numeric()
                    ->sortable(),
            ]);
    }

    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        return $record instanceof Role && $record->name === Admin::SUPER_ADMIN_ROLE
            ? self::getRoleLabel($record->name)
            : parent::getRecordTitle($record);
    }

    public static function getRoleLabel(string $role): string
    {
        return $role === Admin::SUPER_ADMIN_ROLE ? __('Super Admin') : $role;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('guard_name', Admin::GUARD);
    }

    /** @param array<string, string> $permissions */
    public static function setPermissionStateForRecordPermissions(Component $component, string $operation, array $permissions, ?Model $record): void
    {
        if (
            $operation === 'view'
            && $record instanceof Role
            && $record->guard_name === Admin::GUARD
            && $record->name === Admin::SUPER_ADMIN_ROLE
        ) {
            $component->state(array_keys($permissions));

            return;
        }

        parent::setPermissionStateForRecordPermissions($component, $operation, $permissions, $record);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRoles::route('/'),
            'create' => CreateRole::route('/create'),
            'view' => ViewRole::route('/{record}'),
            'edit' => EditRole::route('/{record}/edit'),
        ];
    }

    /** @param iterable<string> $permissions */
    public static function authorizeRoleChanges(string $name, iterable $permissions): void
    {
        $admin = Filament::auth()->user();
        abort_unless($admin instanceof Admin, 403);

        if ($admin->isSuperAdmin()) {
            return;
        }

        abort_if($name === Admin::SUPER_ADMIN_ROLE, 403);

        foreach ($permissions as $permission) {
            abort_unless($admin->checkPermissionTo($permission, Admin::GUARD), 403);
        }
    }
}
