<div class="p-6">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-slate-800">Attendance Management</h2>
        <p class="text-slate-500">Mark and track daily student attendance.</p>
    </div>

    <div class="card mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Select Class</label>
                <select wire:model.live="class_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    <option value="">Choose Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Select Section</label>
                <select wire:model.live="section_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    <option value="">Choose Section</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Date</label>
                <input wire:model.live="date" type="date" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
            </div>
        </div>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 animate-fade-in" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    @if($class_id && $section_id)
    <div class="card overflow-hidden animate-fade-in">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="pb-4 font-semibold text-slate-600">Student Name</th>
                        <th class="pb-4 font-semibold text-slate-600">Roll Number</th>
                        <th class="pb-4 font-semibold text-slate-600 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($students as $student)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-xs font-bold">
                                    {{ substr($student->user->name, 0, 1) }}
                                </div>
                                <span class="font-medium text-slate-800">{{ $student->user->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 text-sm text-slate-500">
                            {{ $student->roll_number }}
                        </td>
                        <td class="py-4">
                            <div class="flex justify-center gap-4">
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" wire:model="attendanceData.{{ $student->id }}" value="present" class="hidden peer">
                                    <div class="w-5 h-5 border-2 border-slate-200 rounded-full peer-checked:border-green-500 peer-checked:bg-green-500 flex items-center justify-center transition-all">
                                        <div class="w-2 h-2 bg-white rounded-full scale-0 peer-checked:scale-100 transition-transform"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 peer-checked:text-green-600">Present</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" wire:model="attendanceData.{{ $student->id }}" value="absent" class="hidden peer">
                                    <div class="w-5 h-5 border-2 border-slate-200 rounded-full peer-checked:border-red-500 peer-checked:bg-red-500 flex items-center justify-center transition-all">
                                        <div class="w-2 h-2 bg-white rounded-full scale-0 peer-checked:scale-100 transition-transform"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 peer-checked:text-red-600">Absent</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer group">
                                    <input type="radio" wire:model="attendanceData.{{ $student->id }}" value="late" class="hidden peer">
                                    <div class="w-5 h-5 border-2 border-slate-200 rounded-full peer-checked:border-orange-500 peer-checked:bg-orange-500 flex items-center justify-center transition-all">
                                        <div class="w-2 h-2 bg-white rounded-full scale-0 peer-checked:scale-100 transition-transform"></div>
                                    </div>
                                    <span class="text-xs font-bold text-slate-400 peer-checked:text-orange-600">Late</span>
                                </label>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8 flex justify-end">
            <button wire:click="saveAttendance" class="btn-primary px-10">
                <x-lucide-check-circle class="w-5 h-5" />
                Save Attendance
            </button>
        </div>
    </div>
    @else
    <div class="card flex flex-col items-center justify-center py-20 text-center">
        <div class="w-20 h-20 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mb-4">
            <x-lucide-calendar-days class="w-10 h-10" />
        </div>
        <h3 class="text-lg font-bold text-slate-800">Select Class & Section</h3>
        <p class="text-slate-500 max-w-xs mx-auto">Please select a class and section to load the student list for attendance.</p>
    </div>
    @endif
</div>
