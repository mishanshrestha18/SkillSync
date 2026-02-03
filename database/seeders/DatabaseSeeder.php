<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Constants\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Import Hash facade

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create Manager
        User::factory()->create([
            'name' => 'Manager User',
            'email' => 'manager@skillsync.com',
            'password' => Hash::make('password'), // Use Hash::make() explicitly if not handled by factory/mutator
            'role' => Role::MANAGER,
        ]);

        // Create Freelancer
        User::factory()->create([
            'name' => 'Freelancer User',
            'email' => 'freelancer@skillsync.com',
            'password' => Hash::make('password'),
            'role' => Role::FREELANCER,
        ]);

        // Create Finance User
        User::factory()->create([
            'name' => 'Finance User',
            'email' => 'finance@skillsync.com',
            'password' => Hash::make('password'),
            'role' => Role::FINANCE,
        ]);
    }
}
