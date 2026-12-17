<?php

namespace App\Filament\Resources\Admins\Schemas;

use App\Filament\Resources\Roles\RoleResource;
use App\Models\Admin;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rules\Unique;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Admin Information'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Name'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('user_name')
                            ->label(__('Username'))
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('email')
                            ->label(__('Email address'))
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        self::roles(),
                    ])
                    ->columns(2),
                Section::make(__('Security'))
                    ->schema([
                        TextInput::make('password')
                            ->label(__('Password'))
                            ->password()
                            ->autocomplete('new-password')
                            ->revealable()
                            ->required()
                            ->rule(Password::defaults())
                            ->maxLength(72),
                    ])
                    ->visibleOn('create'),
            ])
            ->columns(1);
    }

    private static function roles(): Select
    {
        return Select::make('roles')
            ->label(__('Roles'))
            ->multiple()
            ->relationship(
                name: 'roles',
                titleAttribute: 'name',
                modifyQueryUsing: fn (Builder $query): Builder => $query->where('guard_name', Admin::GUARD),
            )
            ->getOptionLabelFromRecordUsing(fn (Role $record): string => RoleResource::getRoleLabel($record->name))
            ->searchable()
            ->preload()
            ->required()
            ->rules(fn (?Admin $record): array => $record?->isSuperAdmin()
                ? [Rule::contains((string) Role::findByName(Admin::SUPER_ADMIN_ROLE, Admin::GUARD)->getKey())]
                : [])
            ->validationMessages(['contains' => __('The Super Admin role must remain selected.')])
            ->nestedRecursiveRules([Rule::exists(Role::class, 'id')->where('guard_name', Admin::GUARD)])
            ->createOptionModalHeading(__('Add role'))
            ->createOptionAction(fn (Action $action): Action => $action
                ->label(__('Add role'))
                ->authorize(fn (): bool => Gate::forUser(Filament::auth()->user())->allows('create', Role::class)))
            ->createOptionForm([
                TextInput::make('name')
                    ->label(__('Name'))
                    ->required()
                    ->maxLength(255)
                    ->notIn([Admin::SUPER_ADMIN_ROLE])
                    ->unique(Role::class, 'name', modifyRuleUsing: fn (Unique $rule): Unique => $rule->where('guard_name', Admin::GUARD)),
                Toggle::make('panel_access')
                    ->label(__('shield.access_admin_panel'))
                    ->default(true),
            ])
            ->createOptionUsing(function (array $data): int|string {
                Gate::forUser(Filament::auth()->user())->authorize('create', Role::class);
                RoleResource::authorizeRoleChanges($data['name'], $data['panel_access'] ? [Admin::PANEL_ACCESS_PERMISSION] : []);

                return DB::transaction(function () use ($data): int|string {
                    $role = Role::create(['name' => $data['name'], 'guard_name' => Admin::GUARD]);

                    if ($data['panel_access']) {
                        $role->givePermissionTo(Permission::findOrCreate(Admin::PANEL_ACCESS_PERMISSION, Admin::GUARD));
                    }

                    return $role->id;
                });
            });
    }
}
