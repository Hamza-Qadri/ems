<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'manage system',
            'manage users',
            'manage staff',
            'view staff details',
            'manage finance',
            'manage academics',
            'manage attendance',
            'view staff attendance',
            'manage exams',
            'manage events',
            'view reports',
            'calculate salary',
            'forward to accountant',
            'view own profile',
            'view own results',
            'pay fees',
            'manage timetable',
            'view timetable',
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdmin = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(\Spatie\Permission\Models\Permission::all());

        $admin = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions([
            'manage academics',
            'manage attendance',
            'manage exams',
            'manage timetable',
            'view timetable',
            'view own profile',
        ]);

        $accountant = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'accountant']);
        $accountant->givePermissionTo(['manage finance', 'view reports']);

        $teacher = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'teacher']);
        $teacher->givePermissionTo(['manage academics', 'manage exams', 'manage attendance']);

        $hr = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'hr_manager']);
        $hr->givePermissionTo([
            'manage staff',
            'view staff details',
            'manage attendance',
            'view staff attendance',
            'calculate salary',
            'forward to accountant',
            'view reports'
        ]);

        $student = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'student']);
        $student->givePermissionTo(['view own profile', 'view own results', 'pay fees']);

        $parent = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'parent']);
        $parent->givePermissionTo(['view own profile', 'view own results', 'pay fees']);

        $eventManager = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'event_manager']);
        $eventManager->givePermissionTo(['manage events']);

        $faculty = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'faculty']);
        $faculty->givePermissionTo(['manage academics', 'manage exams', 'manage attendance', 'manage timetable', 'view timetable']);

        $it = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'it_networking']);
        $it->givePermissionTo(['manage system', 'view reports']);

        $staff = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'staff']);
        $staff->givePermissionTo(['view own profile']);
    }
}
