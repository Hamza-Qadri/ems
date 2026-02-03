<div class="sidebar glass animate-slide-in" x-data="{ open: false }" :class="{ 'open': open }">
    <div class="flex items-center gap-3 mb-8 px-2">
        <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center text-white shadow-lg">
            <x-lucide-graduation-cap class="w-6 h-6" />
        </div>
        <span class="text-xl font-bold tracking-tight text-slate-800">SMS Unified</span>
    </div>

    <nav class="flex flex-col gap-1">
        <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" wire:navigate>
            <x-lucide-layout-dashboard class="w-5 h-5" />
            <span>Dashboard</span>
        </a>

        @can('manage users')
        <a href="{{ route('users.index') }}" class="sidebar-item {{ request()->routeIs('users.index') ? 'active' : '' }}" wire:navigate>
            <x-lucide-users class="w-5 h-5" />
            <span>User Management</span>
        </a>
        @endcan

        @can('manage staff')
        <a href="{{ route('staff.index') }}" class="sidebar-item {{ request()->routeIs('staff.index') ? 'active' : '' }}" wire:navigate>
            <x-lucide-user-cog class="w-5 h-5" />
            <span>Staff Management</span>
        </a>
        @endcan

        @can('view staff attendance')
        <a href="{{ route('hr.staff-attendance') }}" class="sidebar-item {{ request()->routeIs('hr.staff-attendance') ? 'active' : '' }}" wire:navigate>
            <x-lucide-calendar-check class="w-5 h-5" />
            <span>Staff Attendance</span>
        </a>
        @endcan

        @can('manage academics')
        <a href="{{ route('classes.index') }}" class="sidebar-item {{ request()->routeIs('classes.index') ? 'active' : '' }}" wire:navigate>
            <x-lucide-book-open class="w-5 h-5" />
            <span>Academics</span>
        </a>
        <a href="{{ route('students.index') }}" class="sidebar-item {{ request()->routeIs('students.index') ? 'active' : '' }}" wire:navigate>
            <x-lucide-graduation-cap class="w-5 h-5" />
            <span>Students</span>
        </a>
        @endcan

        @can('view timetable')
        <a href="{{ route('timetable.index') }}" class="sidebar-item {{ request()->routeIs('timetable.index') ? 'active' : '' }}" wire:navigate>
            <x-lucide-calendar class="w-5 h-5" />
            <span>Timetable</span>
        </a>
        @endcan

        @can('manage attendance')
        <a href="{{ route('attendance.index') }}" class="sidebar-item {{ request()->routeIs('attendance.index') ? 'active' : '' }}" wire:navigate>
            <x-lucide-calendar-check class="w-5 h-5" />
            <span>Attendance</span>
        </a>
        @endcan

        @can('manage exams')
        <a href="{{ route('exams.index') }}" class="sidebar-item {{ request()->routeIs('exams.index') ? 'active' : '' }}" wire:navigate>
            <x-lucide-clipboard-list class="w-5 h-5" />
            <span>Examinations</span>
        </a>
        @endcan

        @can('manage finance')
        <a href="{{ route('fees.index') }}" class="sidebar-item {{ request()->routeIs('fees.index') ? 'active' : '' }}" wire:navigate>
            <x-lucide-wallet class="w-5 h-5" />
            <span>Finance</span>
        </a>
        @endcan

        @can('manage events')
        <a href="#" class="sidebar-item" wire:navigate>
            <x-lucide-party-popper class="w-5 h-5" />
            <span>Events</span>
        </a>
        @endcan

        <div class="mt-auto pt-8 border-t border-slate-100">
            <a href="{{ route('profile') }}" class="sidebar-item {{ request()->routeIs('profile') ? 'active' : '' }}" wire:navigate>
                <x-lucide-user-circle class="w-5 h-5" />
                <span>My Profile</span>
            </a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-item w-full text-left">
                    <x-lucide-log-out class="w-5 h-5" />
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>
</div>
