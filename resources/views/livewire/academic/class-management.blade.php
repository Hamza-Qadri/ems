<div class="p-6">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Academic Management</h2>
            <p class="text-slate-500">Manage school classes and their sections.</p>
        </div>
        <button wire:click="openClassModal" class="btn-primary">
            <x-lucide-plus-circle class="w-5 h-5" />
            Add New Class
        </button>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 animate-fade-in" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($classes as $class)
        <div class="card animate-fade-in">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">{{ $class->name }}</h3>
                    <p class="text-xs text-slate-500 font-mono uppercase tracking-wider">{{ $class->code ?? 'No Code' }}</p>
                </div>
                <div class="flex gap-1">
                    <button wire:click="deleteClass({{ $class->id }})" onclick="confirm('Delete this class and all its sections?') || event.stopImmediatePropagation()" class="p-2 text-slate-400 hover:text-red-600 transition-colors">
                        <x-lucide-trash-2 class="w-4 h-4" />
                    </button>
                </div>
            </div>

            <div class="space-y-3 mb-6">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Sections</p>
                <div class="flex flex-wrap gap-2">
                    @forelse($class->sections as $section)
                    <div class="group flex items-center gap-2 px-3 py-1 bg-slate-50 border border-slate-200 rounded-lg text-sm font-medium text-slate-700 hover:border-indigo-200 hover:bg-indigo-50 transition-all">
                        <span>{{ $section->name }}</span>
                        <button wire:click="deleteSection({{ $section->id }})" class="opacity-0 group-hover:opacity-100 text-slate-400 hover:text-red-600 transition-all">
                            <x-lucide-x class="w-3 h-3" />
                        </button>
                    </div>
                    @empty
                    <p class="text-sm text-slate-400 italic">No sections added yet.</p>
                    @endforelse
                </div>
            </div>

            <button wire:click="openSectionModal({{ $class->id }})" class="w-full py-2 bg-slate-50 text-slate-600 text-sm font-bold rounded-xl border border-dashed border-slate-300 hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-300 transition-all flex items-center justify-center gap-2">
                <x-lucide-plus class="w-4 h-4" />
                Add Section
            </button>
        </div>
        @endforeach
    </div>

    <!-- Class Modal -->
    @if($isClassModalOpen)
    <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-fade-in">
                <div class="bg-white px-8 pt-8 pb-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Add New Class</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Class Name</label>
                            <input wire:model="name" type="text" placeholder="e.g. Grade 10" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Class Code (Optional)</label>
                            <input wire:model="code" type="text" placeholder="e.g. G10" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('code') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 flex justify-end gap-3">
                    <button wire:click="closeClassModal" class="px-6 py-2 text-slate-600 font-semibold hover:text-slate-800 transition-colors">Cancel</button>
                    <button wire:click="storeClass" class="btn-primary">Create Class</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Section Modal -->
    @if($isSectionModalOpen)
    <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-fade-in">
                <div class="bg-white px-8 pt-8 pb-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Add Section</h3>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Section Name</label>
                        <input wire:model="sectionName" type="text" placeholder="e.g. A, B, or Blue" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        @error('sectionName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 flex justify-end gap-3">
                    <button wire:click="closeSectionModal" class="px-6 py-2 text-slate-600 font-semibold hover:text-slate-800 transition-colors">Cancel</button>
                    <button wire:click="storeSection" class="btn-primary">Add Section</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
