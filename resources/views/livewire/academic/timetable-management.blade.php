<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Class Schedule</h2>
            <p class="text-slate-500 text-sm">Manage regular and extra classes</p>
        </div>
        <button wire:click="openModal" class="btn-primary flex items-center gap-2">
            <x-lucide-plus class="w-4 h-4" />
            Schedule Class
        </button>
    </div>

    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700">
            {{ session('message') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Class & Section</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Subject</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Day</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Time</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Room</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Type</th>
                    <th class="px-6 py-4 text-sm font-semibold text-slate-600 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($timetables as $item)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-medium text-slate-800">{{ $item->section->schoolClass->name }}</div>
                            <div class="text-xs text-slate-500">Section: {{ $item->section->name }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $item->subject->name }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $item->day_of_week }}</td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ \Carbon\Carbon::parse($item->start_time)->format('h:i A') }} - 
                            {{ \Carbon\Carbon::parse($item->end_time)->format('h:i A') }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">{{ $item->room_number ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $item->type === 'extra' ? 'bg-amber-100 text-amber-700' : 'bg-blue-100 text-blue-700' }}">
                                {{ ucfirst($item->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button wire:click="edit({{ $item->id }})" class="p-2 text-slate-400 hover:text-indigo-600 transition-colors">
                                    <x-lucide-edit class="w-4 h-4" />
                                </button>
                                <button wire:click="delete({{ $item->id }})" wire:confirm="Are you sure you want to delete this schedule?" class="p-2 text-slate-400 hover:text-red-600 transition-colors">
                                    <x-lucide-trash-2 class="w-4 h-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-500">No classes scheduled yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
            {{ $timetables->links() }}
        </div>
    </div>

    <!-- Schedule Modal -->
    @if($isModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
                <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="text-xl font-bold text-slate-800">{{ $timetableId ? 'Edit Schedule' : 'Schedule New Class' }}</h3>
                    <button wire:click="closeModal" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <x-lucide-x class="w-6 h-6" />
                    </button>
                </div>

                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Section</label>
                            <select wire:model="section_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Select Section</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->schoolClass->name }} - {{ $section->name }}</option>
                                @endforeach
                            </select>
                            @error('section_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Subject</label>
                            <select wire:model="subject_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Select Subject</option>
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            @error('subject_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Day of Week</label>
                            <select wire:model="day_of_week" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Select Day</option>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                                <option value="Saturday">Saturday</option>
                                <option value="Sunday">Sunday</option>
                            </select>
                            @error('day_of_week') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Class Type</label>
                            <select wire:model="type" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="regular">Regular Class</option>
                                <option value="extra">Extra Class</option>
                            </select>
                            @error('type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Start Time</label>
                            <input wire:model="start_time" type="time" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('start_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">End Time</label>
                            <input wire:model="end_time" type="time" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('end_time') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Room Number</label>
                            <input wire:model="room_number" type="text" placeholder="e.g. Lab 101" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('room_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button wire:click="closeModal" class="px-6 py-2 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-all">
                            Cancel
                        </button>
                        <button wire:click="store" class="btn-primary">
                            {{ $timetableId ? 'Update Schedule' : 'Schedule Class' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
