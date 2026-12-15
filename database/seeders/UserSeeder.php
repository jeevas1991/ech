<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Roles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo accounts, one per role. Passwords are development defaults and must be
 * changed (or the accounts removed) before the app is used with real data.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Hospital@2026');

        $people = [
            ['name' => 'System Administrator', 'username' => 'admin', 'role' => Roles::Admin, 'designation' => 'Administrator'],
            ['name' => 'Front Desk', 'username' => 'frontdesk', 'role' => Roles::FrontDesk, 'designation' => 'Admission desk'],
            ['name' => 'Ward Nurse', 'username' => 'ward', 'role' => Roles::Ward, 'designation' => 'Staff nurse'],
            ['name' => 'Accounts', 'username' => 'accounts', 'role' => Roles::Accounts, 'designation' => 'Billing'],
            ['name' => 'Pharmacy', 'username' => 'pharmacy', 'role' => Roles::Pharmacy, 'designation' => 'Pharmacy'],
            ['name' => 'Report Viewer', 'username' => 'viewer', 'role' => Roles::Viewer, 'designation' => 'Management'],
            ['name' => 'Ward TV', 'username' => 'tv', 'role' => Roles::Tv, 'designation' => 'Kiosk display'],
        ];

        foreach ($people as $person) {
            $user = User::query()->updateOrCreate(
                ['username' => $person['username']],
                [
                    'name' => $person['name'],
                    'email' => $person['username'].'@eastcoasthospital.local',
                    'designation' => $person['designation'],
                    'is_active' => true,
                    'password' => $password,
                ],
            );

            $user->syncRoles([$person['role']]);
        }
    }
}
