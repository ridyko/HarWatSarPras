<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Default Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@harwat.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);

        // Default Operator
        User::create([
            'name' => 'Operator Ruangan',
            'email' => 'operator@harwat.com',
            'password' => bcrypt('password'),
            'role' => 'operator',
        ]);

        // Default Teknisi
        User::create([
            'name' => 'Teknisi Pro',
            'email' => 'teknisi@harwat.com',
            'password' => bcrypt('password'),
            'role' => 'teknisi',
        ]);

        // Default Manager
        User::create([
            'name' => 'Manager Sarpras',
            'email' => 'manager@harwat.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);

        $this->call([
            AssetSeeder::class,
        ]);
    }
}
