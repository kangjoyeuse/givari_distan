<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD', 'password');

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator',
                'password' => bcrypt($password),
                'email_verified_at' => now(),
            ]
        );

        // If the user already existed but wasn't verified, verify them
        if (is_null($user->email_verified_at)) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        // Assign Super Admin role
        if (method_exists($user, 'assignRole')) {
            $user->syncRoles(['Super Admin']);
        }

        // Create sample users for testing
        $this->createSampleUsers();

        $this->command->info('Admin user created/updated: ' . $email);
        $this->command->info('Default password: ' . $password);
    }

    private function createSampleUsers(): void
    {
        $users = [
            [
                'name' => 'Admin Staff',
                'email' => 'admin.staff@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'role' => 'Admin',
            ],
            [
                'name' => 'Editor Content',
                'email' => 'editor@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'role' => 'Editor',
            ],
            [
                'name' => 'Viewer User',
                'email' => 'viewer@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'role' => 'Viewer',
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['role'];
            unset($userData['role']);

            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );

            if (method_exists($user, 'assignRole')) {
                $user->syncRoles([$role]);
            }
        }
    }
}
