<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Staff Attendance') }}
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Staff Attendance</h2>
                <p class="text-slate-500">Track and manage staff attendance records.</p>
            </div>
            <div class="flex gap-3">
                <input wire:model.live="selectedDate" type="date" class="px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                <button wire:click="saveAttendance" class="btn-primary">
                    <x-lucide-save class="w-5 h-5" />
                    Save Attendance
                </button>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 animate-fade-in" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="pb-4 font-semibold text-slate-600">Staff Member</th>
                            <th class="pb-4 font-semibold text-slate-600">Employee ID</th>
                            <th class="pb-4 font-semibold text-slate-600">Department</th>
                            <th class="pb-4 font-semibold text-slate-600">Attendance Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($staffMembers as $staff)
                        <tr class="group hover:bg-slate-50 transition-colors">
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center font-bold">
                                        {{ substr($staff->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $staff->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $staff->designation }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 text-sm text-slate-600">
                                {{ $staff->employee_id }}
                            </td>
                            <td class="py-4 text-sm text-slate-600">
                                {{ $staff->department }}
                            </td>
                            <td class="py-4">
                                <select wire:model="attendanceData.{{ $staff->id }}" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="present">✓ Present</option>
                                    <option value="absent">✗ Absent</option>
                                    <option value="late">⏰ Late</option>
                                    <option value="half_day">½ Half Day</option>
                                </select>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $staffMembers->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
