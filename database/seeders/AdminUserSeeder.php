<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@mola-yemen.org';

        if (Admin::query()->where('email', $email)->exists()) {
            return;
        }

        $password = Env::get('MOLA_ADMIN_PASSWORD');
        if ($password === null || $password === '') {
            $password = $this->command?->secret('Password for '.$email, fallback: false);
        }

        if (! is_string($password) || strlen($password) < 8) {
            throw new RuntimeException('Set MOLA_ADMIN_PASSWORD to at least 8 characters before running AdminUserSeeder.');
        }

        DB::transaction(function () use ($email, $password): void {
            $role = Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD);
            $admin = Admin::create([
                'user_name' => 'admin',
                'name' => 'Admin',
                'email' => $email,
                'password' => $password,
            ]);

            $admin->assignRole($role);
        });
    }
}
