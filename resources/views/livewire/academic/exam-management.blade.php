<div class="p-6">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Examination Management</h2>
            <p class="text-slate-500">Schedule exams and manage student marks.</p>
        </div>
        <button wire:click="openModal" class="btn-primary">
            <x-lucide-plus-circle class="w-5 h-5" />
            Create New Exam
        </button>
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
                <input wire:model.live="search" type="text" placeholder="Search exams by name..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="pb-4 font-semibold text-slate-600">Exam Name</th>
                        <th class="pb-4 font-semibold text-slate-600">Class / Section</th>
                        <th class="pb-4 font-semibold text-slate-600">Date</th>
                        <th class="pb-4 font-semibold text-slate-600">Total Marks</th>
                        <th class="pb-4 font-semibold text-slate-600 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($exams as $exam)
                    <tr class="group hover:bg-slate-50 transition-colors">
                        <td class="py-4">
                            <p class="font-semibold text-slate-800">{{ $exam->name }}</p>
                            <p class="text-xs text-slate-500">{{ $exam->description }}</p>
                        </td>
                        <td class="py-4">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-full">
                                {{ $exam->schoolClass->name }} - {{ $exam->section->name }}
                            </span>
                        </td>
                        <td class="py-4 text-sm text-slate-500">
                            {{ date('M d, Y', strtotime($exam->date)) }}
                        </td>
                        <td class="py-4 text-sm font-bold text-slate-700">
                            {{ $exam->total_marks }}
                        </td>
                        <td class="py-4 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button wire:click="openMarkingModal({{ $exam->id }})" class="p-2 text-slate-400 hover:text-green-600 transition-colors" title="Mark Attendance">
                                    <x-lucide-check-square class="w-5 h-5" />
                                </button>
                                <button wire:click="edit({{ $exam->id }})" class="p-2 text-slate-400 hover:text-indigo-600 transition-colors">
                                    <x-lucide-edit class="w-5 h-5" />
                                </button>
                                <button onclick="confirm('Are you sure?') || event.stopImmediatePropagation()" wire:click="delete({{ $exam->id }})" class="p-2 text-slate-400 hover:text-red-600 transition-colors">
                                    <x-lucide-trash-2 class="w-5 h-5" />
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $exams->links() }}
        </div>
    </div>

    <!-- Exam Modal -->
    @if($isModalOpen)
    <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-fade-in">
                <div class="bg-white px-8 pt-8 pb-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">
                        {{ $examId ? 'Edit Exam' : 'Create New Exam' }}
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Exam Name</label>
                            <input wire:model="name" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Description</label>
                            <textarea wire:model="description" rows="2" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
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
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Date</label>
                                <input wire:model="date" type="date" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                @error('date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Total Marks</label>
                                <input wire:model="total_marks" type="number" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                @error('total_marks') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 flex justify-end gap-3">
                    <button wire:click="closeModal" class="px-6 py-2 text-slate-600 font-semibold hover:text-slate-800 transition-colors">
                        Cancel
                    </button>
                    <button wire:click="store" class="btn-primary">
                        {{ $examId ? 'Update Exam' : 'Create Exam' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Marking Modal -->
    @if($isMarkingModalOpen)
    <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full animate-fade-in">
                <div class="bg-white px-8 pt-8 pb-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Enter Marks (Total: {{ $total_marks }})</h3>
                    
                    <div class="max-h-[60vh] overflow-y-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200">
                                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Student</th>
                                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Theory Marks</th>
                                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Practical Marks</th>
                                    <th class="px-6 py-4 text-sm font-semibold text-slate-600">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($marksData as $studentId => $data)
                                    @php $student = \App\Models\Student::find($studentId); @endphp
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-slate-800">{{ $student->user->name }}</div>
                                            <div class="text-xs text-slate-500">ID: {{ $student->student_id }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <input wire:model="marksData.{{ $studentId }}.marks_obtained" type="number" step="0.01" class="w-24 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                        </td>
                                        <td class="px-6 py-4">
                                            <input wire:model="marksData.{{ $studentId }}.practical_marks" type="number" step="0.01" class="w-24 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                        </td>
                                        <td class="px-6 py-4">
                                            <input wire:model="marksData.{{ $studentId }}.remarks" type="text" placeholder="Remarks..." class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 flex justify-end gap-3">
                    <button wire:click="$set('isMarkingModalOpen', false)" class="px-6 py-2 text-slate-600 font-semibold hover:text-slate-800 transition-colors">
                        Cancel
                    </button>
                    <button wire:click="saveMarks" class="btn-primary">
                        Save Marks
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
