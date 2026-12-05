<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        $user = User::updateOrCreate(
            [
                'email' => 'admin@celebpiks.com',
            ],
            [
                'name' => 'CELEBPIKS Administrator',
                'password' => Hash::make('Admin@1234'),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $user->syncRoles([
            $superAdminRole,
        ]);
    }
}