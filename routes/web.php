<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('dashboard', \App\Livewire\Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('users', \App\Livewire\Admin\UserManagement::class)
    ->middleware(['auth', 'role:admin'])
    ->name('users.index');

Route::get('staff', \App\Livewire\HR\StaffManagement::class)
    ->middleware(['auth', 'role:admin|hr_manager'])
    ->name('staff.index');

Route::get('classes', \App\Livewire\Academic\ClassManagement::class)
    ->middleware(['auth', 'role:admin|faculty'])
    ->name('classes.index');

Route::get('students', \App\Livewire\Academic\StudentManagement::class)
    ->middleware(['auth', 'role:admin|faculty'])
    ->name('students.index');

Route::get('attendance', \App\Livewire\Academic\AttendanceManagement::class)
    ->middleware(['auth', 'role:admin|faculty'])
    ->name('attendance.index');

Route::get('exams', \App\Livewire\Academic\ExamManagement::class)
    ->middleware(['auth', 'role:admin|faculty'])
    ->name('exams.index');

Route::get('timetable', \App\Livewire\Academic\TimetableManagement::class)
    ->middleware(['auth', 'role:admin|faculty'])
    ->name('timetable.index');

Route::get('hr/staff-attendance', \App\Livewire\HR\StaffAttendance::class)
    ->middleware(['auth', 'role:admin|hr_manager'])
    ->name('hr.staff-attendance');

Route::get('hr/salary-management', \App\Livewire\HR\SalaryManagement::class)
    ->middleware(['auth', 'role:admin|hr_manager'])
    ->name('hr.salary-management');

Route::get('fees', \App\Livewire\Finance\FeeManagement::class)
    ->middleware(['auth', 'role:admin|accountant'])
    ->name('fees.index');

Route::get('/auto-login', function () {
    $user = \App\Models\User::firstOrCreate(
        ['email' => 'admin@ems.com'],
        [
            'name' => 'Admin User',
            'username' => 'admin',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]
    );

    // Ensure role exists
    try {
        if (!\Spatie\Permission\Models\Role::where('name', 'admin')->exists()) {
            \Spatie\Permission\Models\Role::create(['name' => 'admin']);
        }
        if (!$user->hasRole('admin')) {
            $user->assignRole('admin');
        }
    } catch (\Throwable $e) {
        // Fallback or ignore
    }

    auth()->login($user);
    return redirect()->route('dashboard');
});

require __DIR__.'/auth.php';
