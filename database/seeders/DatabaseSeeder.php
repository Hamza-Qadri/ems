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
        $this->call(RolesAndPermissionsSeeder::class);

        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@ems.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $admin->assignRole('admin');

        $hr = User::factory()->create([
            'name' => 'HR Manager',
            'email' => 'hr@ems.com',
            'password' => \Illuminate\Support\Facades\Hash::make('hr123'),
            'role' => 'hr_manager',
        ]);

        $hr->assignRole('hr_manager');
    }
}
