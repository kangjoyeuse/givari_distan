<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            AdminUserSeeder::class,
            CategorySeeder::class,
            PostSeeder::class,
            PageSeeder::class,
            EventSeeder::class,
            ProgramSeeder::class,
            ComplaintSeeder::class,
            // ContentSeeder::class, // Disabled to avoid conflicts with specific seeders
        ]);
    }
}
