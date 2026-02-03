<div class="p-6">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Finance Management</h2>
            <p class="text-slate-500">Manage student fees and transactions.</p>
        </div>
        <button wire:click="openModal" class="btn-primary">
            <x-lucide-plus-circle class="w-5 h-5" />
            Generate Fee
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
                <input wire:model.live="search" type="text" placeholder="Search students..." class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="pb-4 font-semibold text-slate-600">Student</th>
                        <th class="pb-4 font-semibold text-slate-600">Class</th>
                        <th class="pb-4 font-semibold text-slate-600">Amount</th>
                        <th class="pb-4 font-semibold text-slate-600">Due Date</th>
                        <th class="pb-4 font-semibold text-slate-600 text-center">Status</th>
                        <th class="pb-4 font-semibold text-slate-600 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($fees as $fee)
                    <tr class="group hover:bg-slate-50 transition-colors">
                        <td class="py-4">
                            <p class="font-semibold text-slate-800">{{ $fee->student->user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $fee->description }}</p>
                        </td>
                        <td class="py-4 text-sm text-slate-500">
                            {{ $fee->schoolClass->name }}
                        </td>
                        <td class="py-4 text-sm font-bold text-slate-700">
                            ${{ number_format($fee->amount, 2) }}
                        </td>
                        <td class="py-4 text-sm text-slate-500">
                            {{ date('M d, Y', strtotime($fee->due_date)) }}
                        </td>
                        <td class="py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $fee->status === 'paid' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                {{ ucfirst($fee->status) }}
                            </span>
                        </td>
                        <td class="py-4 text-right">
                            <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                @if($fee->status !== 'paid')
                                <button wire:click="openPaymentModal({{ $fee->id }})" class="p-2 text-slate-400 hover:text-green-600 transition-colors" title="Collect Payment">
                                    <x-lucide-banknote class="w-5 h-5" />
                                </button>
                                @endif
                                <button wire:click="edit({{ $fee->id }})" class="p-2 text-slate-400 hover:text-indigo-600 transition-colors">
                                    <x-lucide-edit class="w-5 h-5" />
                                </button>
                                <button onclick="confirm('Are you sure?') || event.stopImmediatePropagation()" wire:click="delete({{ $fee->id }})" class="p-2 text-slate-400 hover:text-red-600 transition-colors">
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
            {{ $fees->links() }}
        </div>
    </div>

    <!-- Fee Modal -->
    @if($isModalOpen)
    <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-fade-in">
                <div class="bg-white px-8 pt-8 pb-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">
                        {{ $feeId ? 'Edit Fee' : 'Generate New Fee' }}
                    </h3>
                    
                    <div class="space-y-4">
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
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Student</label>
                                <select wire:model="student_id" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                    <option value="">Select Student</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}">{{ $student->user->name }}</option>
                                    @endforeach
                                </select>
                                @error('student_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Amount</label>
                            <input wire:model="amount" type="number" step="0.01" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Due Date</label>
                            <input wire:model="due_date" type="date" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            @error('due_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Description</label>
                            <textarea wire:model="description" rows="2" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"></textarea>
                        </div>
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 flex justify-end gap-3">
                    <button wire:click="closeModal" class="px-6 py-2 text-slate-600 font-semibold hover:text-slate-800 transition-colors">
                        Cancel
                    </button>
                    <button wire:click="store" class="btn-primary">
                        {{ $feeId ? 'Update Fee' : 'Generate Fee' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Payment Modal -->
    @if($isPaymentModalOpen)
    <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-fade-in">
                <div class="bg-white px-8 pt-8 pb-6">
                    <h3 class="text-xl font-bold text-slate-800 mb-6">Collect Payment</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Payment Method</label>
                            <select wire:model="payment_method" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="cheque">Cheque</option>
                                <option value="online">Online</option>
                            </select>
                        </div>
                        <p class="text-sm text-slate-500">Confirming this will mark the fee as paid and generate a transaction record.</p>
                    </div>
                </div>
                <div class="bg-slate-50 px-8 py-6 flex justify-end gap-3">
                    <button wire:click="$set('isPaymentModalOpen', false)" class="px-6 py-2 text-slate-600 font-semibold hover:text-slate-800 transition-colors">
                        Cancel
                    </button>
                    <button wire:click="processPayment" class="btn-primary">
                        Confirm Payment
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
