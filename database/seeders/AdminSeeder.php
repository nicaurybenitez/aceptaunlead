<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador
        User::firstOrCreate(
            ['email' => 'admin@ezzypush.com'],
            [
                'full_name' => 'Administrador EzzyPush',
                'password' => Hash::make('Admin123!'),
                'dni' => '00000001A',
                'role' => UserRole::ADMIN,
                'status' => UserStatus::ACTIVE,
            ]
        );

        // Senior
        User::firstOrCreate(
            ['email' => 'senior@ezzypush.com'],
            [
                'full_name' => 'Senior EzzyPush',
                'password' => Hash::make('Senior123!'),
                'dni' => '00000002B',
                'role' => UserRole::SENIOR,
                'status' => UserStatus::ACTIVE,
            ]
        );

        // Junior
        User::firstOrCreate(
            ['email' => 'junior@ezzypush.com'],
            [
                'full_name' => 'Junior EzzyPush',
                'password' => Hash::make('Junior123!'),
                'dni' => '00000003C',
                'role' => UserRole::JUNIOR,
                'status' => UserStatus::ACTIVE,
            ]
        );
    }
}
