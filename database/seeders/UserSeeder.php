<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Requires roles to already exist — run after RolePermissionSeeder.
     */
    public function run(): void
    {
        $academyAdmin = User::query()->firstOrCreate(
            ['email' => 'admin@senioracademy.test'],
            [
                'name' => 'Academy Admin',
                'password' => Hash::make('password'),
            ]
        );
        $academyAdmin->syncRoles(['admin']);

        $staffMember = User::query()->firstOrCreate(
            ['email' => 'admin@quickbite.com'],
            [
                'name' => 'Academy Staff',
                'password' => Hash::make('password'),
            ]
        );
        $staffMember->syncRoles(['admin']);
    }
}
