<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD);
        Role::findOrCreate('panel_user', Admin::GUARD);
    }
}
