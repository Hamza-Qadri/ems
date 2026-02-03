<div class="p-6">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Staff Management</h2>
            <p class="text-slate-500">Manage faculty and administrative staff.</p>
        </div>
        <button wire:click="openModal" class="btn-primary">
            <x-lucide-user-plus class="w-5 h-5" />
            Add New Staff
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
                <input wire:model.live="search" type="text" placeholder="Search staff by name or ID..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="pb-4 font-semibold text-slate-600">Staff Member</th>
                        <th class="pb-4 font-semibold text-slate-600">ID / Dept</th>
                        <th class="pb-4 font-semibold text-slate-600">Designation</th>
                        <th class="pb-4 font-semibold text-slate-600">Salary</th>
                        <th class="pb-4 font-semibold text-slate-600 text-right">Actions</th>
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
                                    <p class="text-xs text-slate-500">{{ $staff->user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4">
                            <p class="text-sm font-medium text-slate-800">{{ $staff->employee_id }}</p>
                            <p class="text-xs text-slate-500">{{ $staff->department }}</p>
                        </td>
                        <td class="py-4">
                            <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-full">
                                {{ $staff->designation }}
                            </span>
                        </td>
                        <td class="py-4 text-sm text-slate-600 font-semibold">
                            ${{ number_format($staff->salary, 2) }}
                        </td>
                        <td class="py-4 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button wire:click="edit({{ $staff->id }})" class="p-2 text-slate-400 hover:text-indigo-600 transition-colors">
                                    <x-lucide-edit class="w-5 h-5" />
                                </button>
                                <button onclick="confirm('Are you sure?') || event.stopImmediatePropagation()" wire:click="delete({{ $staff->id }})" class="p-2 text-slate-400 hover:text-red-600 transition-colors">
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
            {{ $staffMembers->links() }}
        </div>
    </div>

    <!-- Modal -->
    @if($isModalOpen)
    <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full animate-fade-in">
                <div class="bg-white px-8 pt-8 pb-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6" id="modal-title">
                        {{ $staffId ? 'Edit Staff Member' : 'Add New Staff Member' }}
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Full Name</label>
                            <input wire:model="name" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Username / User ID</label>
                            <input wire:model="username" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('username') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                            <input wire:model="email" type="email" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Password {{ $staffId ? '(Leave blank to keep current)' : '' }}</label>
                            <input wire:model="password" type="password" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Employee ID</label>
                            <input wire:model="employee_id" type="text" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('employee_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Designation</label>
                            <select wire:model="designation" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="">Select Designation</option>
                                <option value="Faculty/Teacher">Faculty/Teacher</option>
                                <option value="Accountant">Accountant</option>
                                <option value="Networking">Networking</option>
                                <option value="IT">IT</option>
                                <option value="Administration">Administration</option>
                                <option value="HR">HR</option>
                            </select>
                            @error('designation') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Joining Date</label>
                            <input wire:model="joining_date" type="date" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('joining_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Monthly Salary</label>
                            <input wire:model="salary" type="number" step="0.01" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('salary') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <button wire:click="closeModal" class="px-6 py-2 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 transition-all">
                            Cancel
                        </button>
                        <button wire:click="store" class="btn-primary">
                            {{ $staffId ? 'Update Staff' : 'Add Staff' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
