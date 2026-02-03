<div class="p-6">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Student Management</h2>
            <p class="text-slate-500">Register and manage student profiles.</p>
        </div>
        @if(auth()->user()->isAdmin())
        <button wire:click="openModal" class="btn-primary">
            <x-lucide-user-plus class="w-5 h-5" />
            Register Student
        </button>
        @endif
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 animate-fade-in" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="mb-6 flex gap-4">
            <div class="relative flex-1">
                <x-lucide-search class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" />
                <input wire:model.live="search" type="text" placeholder="Search students by name, admission #, or batch..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="pb-4 font-semibold text-slate-600">Student</th>
                        <th class="pb-4 font-semibold text-slate-600">Adm # / Roll</th>
                        <th class="pb-4 font-semibold text-slate-600">Class / Section</th>
                        <th class="pb-4 font-semibold text-slate-600">Batch / Faculty</th>
                        <th class="pb-4 font-semibold text-slate-600">Schedule</th>
                        <th class="pb-4 font-semibold text-slate-600">Gender</th>
                        @if(auth()->user()->isAdmin())
                        <th class="pb-4 font-semibold text-slate-600 text-right">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($students as $student)
                    <tr class="group hover:bg-slate-50 transition-colors">
                        <td class="py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold">
                                    {{ substr($student->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $student->user->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $student->user->email }}</p>
                                    <p class="text-[10px] text-slate-400">ID: {{ $student->user->username }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4">
                            <p class="text-sm font-medium text-slate-800">{{ $student->admission_number }}</p>
                            <p class="text-xs text-slate-500">Roll: {{ $student->roll_number }}</p>
                        </td>
                        <td class="py-4">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-full">
                                {{ $student->schoolClass->name }} - {{ $student->section->name }}
                            </span>
                        </td>
                        <td class="py-4">
                            <p class="text-sm font-medium text-slate-800">Batch: {{ $student->batch_code }}</p>
                            <p class="text-xs text-slate-500">Faculty: {{ $student->faculty->name ?? 'N/A' }}</p>
                        </td>
                        <td class="py-4">
                            <p class="text-sm font-medium text-slate-800">{{ $student->days ?? 'N/A' }}</p>
                            <p class="text-xs text-slate-500">{{ $student->timing ?? 'N/A' }}</p>
                        </td>
                        <td class="py-4 text-sm text-slate-500 capitalize">
                            {{ $student->gender }}
                        </td>
                        @if(auth()->user()->isAdmin())
                        <td class="py-4 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button wire:click="edit({{ $student->id }})" class="p-2 text-slate-400 hover:text-indigo-600 transition-colors">
                                    <x-lucide-edit class="w-5 h-5" />
                                </button>
                                <button onclick="confirm('Are you sure?') || event.stopImmediatePropagation()" wire:click="delete({{ $student->id }})" class="p-2 text-slate-400 hover:text-red-600 transition-colors">
                                    <x-lucide-trash-2 class="w-5 h-5" />
                                </button>
                            </div>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $students->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($isModalOpen)
    <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full animate-fade-in">
                <div class="bg-white px-8 pt-8 pb-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6" id="modal-title">
                        {{ $studentId ? 'Edit Student' : 'Register New Student' }}
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Full Name</label>
                            <input wire:model="name" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Student ID (Login ID)</label>
                            <input wire:model="username" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('username') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                            <input wire:model="password" type="password" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all" placeholder="{{ $studentId ? 'Leave blank to keep current' : '' }}">
                            @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                            <input wire:model="email" type="email" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Mobile Number</label>
                            <input wire:model="phone_number" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('phone_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Admission Number</label>
                            <input wire:model="admission_number" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('admission_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Roll Number</label>
                            <input wire:model="roll_number" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('roll_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Faculty</label>
                            <select wire:model="faculty_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Select Faculty</option>
                                @foreach($faculties as $faculty)
                                    <option value="{{ $faculty->id }}">{{ $faculty->name }}</option>
                                @endforeach
                            </select>
                            @error('faculty_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Batch Code/No.</label>
                            <input wire:model="batch_code" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('batch_code') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Timing</label>
                            <input wire:model="timing" type="text" placeholder="e.g. 10:00 AM - 12:00 PM" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('timing') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Days</label>
                            <select wire:model="days" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Select Days</option>
                                <option value="MWF">MWF (Mon-Wed-Fri)</option>
                                <option value="TTS">TTS (Tue-Thu-Sat)</option>
                            </select>
                            @error('days') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Class</label>
                            <select wire:model.live="class_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                            @error('class_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Section</label>
                            <select wire:model="section_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Select Section</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                                @endforeach
                            </select>
                            @error('section_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Date of Birth</label>
                            <input wire:model="date_of_birth" type="date" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('date_of_birth') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Gender</label>
                            <select wire:model="gender" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            @error('gender') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Address</label>
                            <textarea wire:model="address" rows="3" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"></textarea>
                            @error('address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 flex justify-end gap-3">
                    <button wire:click="closeModal" class="px-6 py-2 text-slate-600 font-semibold hover:text-slate-800 transition-colors">
                        Cancel
                    </button>
                    <button wire:click="store" class="btn-primary">
                        {{ $studentId ? 'Update Student' : 'Register Student' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
