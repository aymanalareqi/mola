<?php

use App\Enums\AdminNavigationGroup;
use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\Login;
use App\Filament\Resources\Admins\AdminResource;
use App\Filament\Resources\Admins\Pages\CreateAdmin;
use App\Filament\Resources\Admins\Pages\EditAdmin;
use App\Filament\Resources\Admins\Pages\ListAdmins;
use App\Filament\Resources\Admins\Pages\ViewAdmin;
use App\Filament\Resources\Roles\Pages\CreateRole;
use App\Filament\Resources\Roles\Pages\EditRole;
use App\Filament\Resources\Roles\Pages\ListRoles;
use App\Filament\Resources\Roles\Pages\ViewRole;
use App\Filament\Resources\Roles\RoleResource;
use App\Models\Admin;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Facades\Filament;
use Filament\Forms\Components\CheckboxList;
use Filament\Livewire\Topbar;
use Filament\Navigation\NavigationManager;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function (): void {
    Filament::setCurrentPanel('admin');
});

it('rejects web accounts and admins without a role at the Filament login', function (): void {
    $user = User::factory()->create();
    $admin = Admin::create([
        'name' => 'Unassigned administrator',
        'user_name' => 'unassigned-admin',
        'email' => 'unassigned@example.test',
        'password' => 'a-test-password',
    ]);

    foreach ([$user->email => 'password', $admin->email => 'a-test-password', $admin->user_name => 'a-test-password'] as $identifier => $password) {
        Livewire::test(Login::class)
            ->fillForm(['email' => $identifier, 'password' => $password])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);
        $this->assertGuest('admin');
    }
});

it('signs in through the admin login page using a username', function (): void {
    $admin = Admin::create([
        'name' => 'Administrator',
        'user_name' => 'dashboard.admin',
        'email' => 'admin@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    app()->setLocale('ar');
    $this->get('/admin/login')->assertOk()->assertSee('اسم المستخدم أو البريد الإلكتروني');

    Livewire::test(Login::class)
        ->fillForm(['email' => ' dashboard.admin ', 'password' => 'a-test-password'])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($admin, Admin::GUARD);
});

it('authenticates the promoted admin and reserves account and role management for super admins', function (): void {
    $admin = Admin::create([
        'name' => 'Administrator',
        'email' => 'admin@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));

    Livewire::test(Login::class)
        ->fillForm(['email' => $admin->email, 'password' => 'a-test-password'])
        ->call('authenticate')
        ->assertHasNoFormErrors();

    $this->assertAuthenticatedAs($admin, 'admin');
    $this->assertGuest('web');
    $this->get('/admin')->assertOk();
    $this->get('/admin/profile')->assertOk();
    $this->get('/admin/admins')->assertForbidden();
    $this->get("/admin/admins/{$admin->getRouteKey()}")->assertForbidden();
    $this->get('/admin/shield/roles')->assertForbidden();

    $this->artisan('shield:super-admin', ['--panel' => 'admin', '--user' => $admin->getKey()])
        ->assertSuccessful();
    $this->actingAs($admin->refresh(), 'admin');
    expect(AdminResource::getNavigationGroup())->toBe(AdminNavigationGroup::UsersRoles)
        ->and(RoleResource::getNavigationGroup())->toBe(AdminNavigationGroup::UsersRoles);

    app()->setLocale('ar');
    app()->forgetInstance(NavigationManager::class);
    $this->get('/admin/admins')
        ->assertOk()
        ->assertSee('إدارة المستخدمين والأدوار')
        ->assertSee('مشرفو النظام');
    $this->get("/admin/admins/{$admin->getRouteKey()}")
        ->assertOk()
        ->assertSee(__('Admin Information'))
        ->assertSee($admin->email)
        ->assertSee(__('Authenticator app enabled'))
        ->assertDontSee($admin->password);
    app()->setLocale('en');
    app()->forgetInstance(NavigationManager::class);
    $this->get('/admin/shield/roles')->assertOk()->assertSee('User & Roles Management');
    $superRole = Role::findByName(Admin::SUPER_ADMIN_ROLE, Admin::GUARD);
    $this->get("/admin/shield/roles/{$superRole->id}/edit")->assertForbidden();
});

it('creates and edits admins through the resource while preserving the password and enforcing the role guard', function (): void {
    $owner = Admin::create([
        'name' => 'Super Admin',
        'email' => 'owner@example.test',
        'password' => 'a-test-password',
    ]);
    $owner->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $adminRole = Role::findOrCreate('panel_user', Admin::GUARD);
    $webRole = Role::findOrCreate('web_role', 'web');
    $this->actingAs($owner, 'admin');
    $form = ['name' => 'New administrator', 'user_name' => 'new-admin', 'email' => 'new@example.test', 'password' => 'another-test-password'];

    Livewire::test(CreateAdmin::class)
        ->fillForm([...$form, 'roles' => [$webRole->id]])
        ->call('create')
        ->assertHasFormErrors(['roles.0']);
    $this->assertDatabaseMissing('admins', ['email' => $form['email']]);

    Livewire::test(CreateAdmin::class)
        ->fillForm([...$form, 'roles' => [$adminRole->id]])
        ->call('create')
        ->assertHasNoFormErrors();

    $admin = Admin::where('email', $form['email'])->firstOrFail();
    expect($admin->hasRole($adminRole))->toBeTrue()
        ->and(Hash::check($form['password'], $admin->password))->toBeTrue();

    $this->get('/admin/admins')->assertOk()->assertSee(__('Username'))->assertSee($form['user_name']);
    Livewire::test(ListAdmins::class)
        ->searchTable($form['user_name'])
        ->assertCanSeeTableRecords([$admin])
        ->assertCanNotSeeTableRecords([$owner]);

    $passwordHash = $admin->password;
    $editor = Role::findOrCreate('editor', Admin::GUARD);

    Livewire::test(EditAdmin::class, ['record' => $admin->getRouteKey()])
        ->assertFormSet(['roles' => [$adminRole->id]])
        ->fillForm(['name' => 'Updated administrator', 'password' => 'ignored-test-password', 'roles' => [$editor->id]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($admin->refresh()->password)->toBe($passwordHash)
        ->and($admin->name)->toBe('Updated administrator')
        ->and($admin->hasRole($editor))->toBeTrue()
        ->and($admin->hasRole($adminRole))->toBeFalse();
});

it('shows a single role selector and preserves the super admin role when saving', function (): void {
    $owner = Admin::create(['name' => 'Owner', 'email' => 'owner@example.test', 'password' => 'owner-test-password']);
    $superRole = Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD);
    $owner->assignRole($superRole);
    $additionalRole = Role::findOrCreate('editor', Admin::GUARD);
    $this->actingAs($owner, Admin::GUARD);

    Livewire::test(EditAdmin::class, ['record' => $owner->getRouteKey()])
        ->assertSee(__('Admin Information'))
        ->assertSee(__('Roles'))
        ->assertFormSet(['roles' => [$superRole->id]])
        ->fillForm(['roles' => [$additionalRole->id]])
        ->call('save')
        ->assertHasFormErrors(['roles' => 'contains'])
        ->fillForm(['roles' => [$superRole->id, $additionalRole->id]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($owner->refresh()->isSuperAdmin())->toBeTrue()
        ->and($owner->hasRole($additionalRole))->toBeTrue();

    Livewire::test(EditAdmin::class, ['record' => $owner->getRouteKey()])
        ->fillForm(['roles' => [$superRole->id]])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($owner->refresh()->isSuperAdmin())->toBeTrue()
        ->and($owner->hasRole($additionalRole))->toBeFalse();
});

it('creates and selects an admin role from the administrator form', function (): void {
    $owner = Admin::create(['name' => 'Owner', 'email' => 'owner@example.test', 'password' => 'owner-test-password']);
    $owner->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($owner, Admin::GUARD);

    $page = Livewire::test(CreateAdmin::class)
        ->assertSee(__('Admin Information'))
        ->assertSee(__('Security'))
        ->fillForm(['name' => 'New administrator', 'user_name' => 'new-admin', 'email' => 'new@example.test', 'password' => 'new-test-password'])
        ->callAction(TestAction::make('createOption')->schemaComponent('roles'), ['name' => 'Content editor']);

    $role = Role::findByName('Content editor', Admin::GUARD);
    $page->assertFormSet(['roles' => [$role->id]])->call('create')->assertHasNoFormErrors();

    $admin = Admin::where('email', 'new@example.test')->firstOrFail();
    expect($admin->hasRole($role))->toBeTrue()
        ->and($role->permissions)->toBeEmpty()
        ->and($admin->canAccessPanel(Filament::getPanel('admin')))->toBeFalse();
});

it('uses the tabbed profile and requires the current password in the user menu', function (): void {
    $admin = Admin::create([
        'name' => 'Profile administrator',
        'email' => 'profile@example.test',
        'password' => 'old-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    $this->get('/admin/profile')
        ->assertOk()
        ->assertSee(__('Main Information'))
        ->assertSee(__('Username'))
        ->assertSee(__('filament-panels::auth/pages/edit-profile.multi_factor_authentication.label'));

    Livewire::test(EditProfile::class)
        ->fillForm(['user_name' => 'profile-admin'])
        ->call('save')
        ->assertHasNoFormErrors();
    expect($admin->refresh()->user_name)->toBe('profile-admin');

    Livewire::test(EditProfile::class)
        ->fillForm(['email' => 'different@example.test'])
        ->call('save')
        ->assertHasFormErrors(['currentPassword']);
    expect($admin->refresh()->email)->toBe('profile@example.test');

    $form = ['password' => 'new-test-password', 'password_confirmation' => 'new-test-password'];
    Livewire::test(Topbar::class)
        ->callAction('updateProfilePassword', [...$form, 'current_password' => 'wrong-test-password'])
        ->assertHasActionErrors(['current_password']);
    expect(Hash::check('old-test-password', $admin->refresh()->password))->toBeTrue();

    Livewire::test(Topbar::class)
        ->callAction('updateProfilePassword', [...$form, 'current_password' => 'old-test-password'])
        ->assertNotified(__('Password updated successfully'));
    expect(Hash::check('new-test-password', $admin->refresh()->password))->toBeTrue();
    $this->get('/admin/profile')->assertOk();
});

it('lets a super admin change another administrator’s password through the resource', function (): void {
    $owner = Admin::create(['name' => 'Owner', 'email' => 'owner@example.test', 'password' => 'owner-test-password']);
    $owner->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $admin = Admin::create(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'admin-test-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($owner, Admin::GUARD);

    Livewire::test(ViewAdmin::class, ['record' => $owner->getRouteKey()])
        ->assertActionHidden('changePassword');
    Livewire::test(ViewAdmin::class, ['record' => $admin->getRouteKey()])
        ->callAction('changePassword', ['password' => 'new-test-password', 'password_confirmation' => 'wrong-test-password'])
        ->assertHasActionErrors(['password_confirmation']);
    expect(Hash::check('admin-test-password', $admin->refresh()->password))->toBeTrue();

    Livewire::test(ViewAdmin::class, ['record' => $admin->getRouteKey()])
        ->callAction('changePassword', ['password' => 'new-test-password', 'password_confirmation' => 'new-test-password'])
        ->assertHasNoActionErrors();
    expect(Hash::check('new-test-password', $admin->refresh()->password))->toBeTrue()
        ->and($admin->getRememberToken())->not->toBeNull();
});

it('allows delegated role management within the administrator’s own permissions', function (): void {
    config()->set('filament-shield.custom_permissions', [
        'View:Reports' => 'View reports',
        'View:RestrictedReport' => 'View restricted report',
    ]);
    Permission::findOrCreate('View:RestrictedReport', Admin::GUARD);
    $admin = Admin::create(['name' => 'Role manager', 'email' => 'roles@example.test', 'password' => 'roles-test-password']);
    $role = Role::findOrCreate('role_manager', Admin::GUARD);
    $reports = Permission::findOrCreate('View:Reports', Admin::GUARD);
    $role->givePermissionTo(
        $reports,
        Permission::findOrCreate('ViewAny:Role', Admin::GUARD),
        Permission::findOrCreate('Create:Role', Admin::GUARD),
        Permission::findOrCreate('Update:Role', Admin::GUARD),
    );
    $admin->assignRole($role);
    $this->actingAs($admin, Admin::GUARD);

    $this->get('/admin/shield/roles')->assertOk();
    $this->get('/admin/shield/roles/create')->assertOk();

    Livewire::test(CreateRole::class)
        ->assertFormFieldIsHidden('guard_name')
        ->fillForm(['name' => 'limited_role', 'custom_permissions_tab' => [$reports->name]])
        ->call('create')
        ->assertHasNoFormErrors();
    $limitedRole = Role::findByName('limited_role', Admin::GUARD);
    expect($limitedRole->hasPermissionTo($reports))->toBeTrue();

    Livewire::test(EditRole::class, ['record' => $limitedRole->getRouteKey()])
        ->assertFormFieldIsHidden('guard_name')
        ->fillForm(['name' => 'updated_role', 'guard_name' => 'web'])
        ->call('save')
        ->assertHasNoFormErrors();
    expect($limitedRole->refresh()->guard_name)->toBe(Admin::GUARD)
        ->and($limitedRole->name)->toBe('updated_role')
        ->and($limitedRole->hasPermissionTo($reports))->toBeTrue();

    Livewire::test(CreateRole::class)
        ->fillForm(['name' => 'forbidden_role', 'custom_permissions_tab' => ['View:RestrictedReport']])
        ->call('create')
        ->assertForbidden();
    $this->assertDatabaseMissing('roles', ['name' => 'forbidden_role']);
});

it('shows every permission selected for the super admin role and uses saved selections for other roles', function (): void {
    config()->set('filament-shield.custom_permissions.View:Reports', 'View reports');
    $admin = Admin::create(['name' => 'Owner', 'email' => 'owner@example.test', 'password' => 'owner-test-password']);
    $superRole = Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD);
    $admin->assignRole($superRole);
    $regularRole = Role::findOrCreate('regular_admin', Admin::GUARD);
    $emptyRole = Role::findOrCreate('unassigned_role', Admin::GUARD);
    $regularRole->givePermissionTo(Permission::findOrCreate('View:Reports', Admin::GUARD));
    $admin->assignRole($regularRole);
    Admin::create(['name' => 'Editor', 'email' => 'editor@example.test', 'password' => 'editor-test-password'])->assignRole($regularRole);
    $this->actingAs($admin, Admin::GUARD);

    $page = Livewire::test(ViewRole::class, ['record' => $superRole->getRouteKey()])
        ->assertFormSet([
            'select_all' => true,
            'custom_permissions_tab' => array_keys(config('filament-shield.custom_permissions')),
        ]);

    $permissionLists = collect($page->instance()->form->getFlatFields())
        ->filter(fn ($field): bool => $field instanceof CheckboxList);
    expect($permissionLists->count())->toBeGreaterThanOrEqual(2);
    foreach ($permissionLists as $list) {
        expect($list->getState())->toEqual(array_keys($list->getOptions()));
    }
    expect($superRole->permissions()->count())->toBe(0);

    app()->setLocale('ar');
    $this->get('/admin/shield/roles')->assertOk()->assertSee('المسؤول العام');
    Livewire::test(ListRoles::class)
        ->assertTableColumnHidden('guard_name')
        ->assertTableColumnFormattedStateSet('permissions_count', 'الكل', $superRole)
        ->assertTableColumnFormattedStateSet('permissions_count', 1, $regularRole)
        ->assertTableColumnStateSet('admins_count', 1, $superRole)
        ->assertTableColumnStateSet('admins_count', 2, $regularRole)
        ->assertTableColumnStateSet('admins_count', 0, $emptyRole)
        ->sortTable('admins_count', 'desc')
        ->assertCanSeeTableRecords([$regularRole, $superRole, $emptyRole], inOrder: true);
    Livewire::test(ViewRole::class, ['record' => $superRole->getRouteKey()])
        ->assertSee('المسؤول العام')
        ->assertFormFieldIsHidden('guard_name')
        ->assertFormSet(['name' => 'المسؤول العام', 'select_all' => true]);
    expect($superRole->refresh()->name)->toBe(Admin::SUPER_ADMIN_ROLE);

    Livewire::test(ViewRole::class, ['record' => $regularRole->getRouteKey()])
        ->assertFormSet(['select_all' => false, 'custom_permissions_tab' => ['View:Reports']]);
});

it('verifies the second factor for enrolled admins', function (bool $useRecoveryCode): void {
    $admin = Admin::create([
        'name' => 'Enrolled administrator',
        'user_name' => 'enrolled-admin',
        'email' => 'enrolled@example.test',
        'password' => 'a-test-password',
    ]);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $provider = Filament::getPanel('admin')->getMultiFactorAuthenticationProviders()['app'];
    expect($provider)->toBeInstanceOf(AppAuthentication::class);
    $secret = $provider->generateSecret();
    $admin->saveAppAuthenticationSecret($secret);
    $code = 'a-test-recovery-code';
    $provider->saveRecoveryCodes($admin, [$code]);

    expect($admin->getRawOriginal('app_authentication_secret'))->not->toBe($secret)
        ->and($admin->toArray())->not->toHaveKeys(['app_authentication_secret', 'app_authentication_recovery_codes']);

    $login = Livewire::test(Login::class)
        ->fillForm(['email' => $useRecoveryCode ? $admin->email : $admin->user_name, 'password' => 'a-test-password'])
        ->call('authenticate')
        ->assertHasNoFormErrors()
        ->assertSet('userUndertakingMultiFactorAuthentication', fn (?string $value): bool => filled($value));
    $this->assertGuest('admin');

    if ($useRecoveryCode) {
        $login->set('data.multiFactor.app.useRecoveryCode', true)
            ->set('data.multiFactor.app.recoveryCode', $code);
    } else {
        $login->set('data.multiFactor.app.code', $provider->getCurrentCode($admin));
    }

    $login->call('authenticate')->assertHasNoErrors();
    $this->assertAuthenticatedAs($admin, 'admin');
    expect($admin->refresh()->getAppAuthenticationRecoveryCodes())->toHaveCount($useRecoveryCode ? 0 : 1);
})->with(['authenticator app' => false, 'recovery code' => true]);
