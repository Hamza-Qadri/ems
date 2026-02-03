<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Salary Management') }}
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Salary Management</h2>
                <p class="text-slate-500">Calculate and manage staff salaries.</p>
            </div>
            <button wire:click="openCalculateModal" class="btn-primary">
                <x-lucide-calculator class="w-5 h-5" />
                Calculate Salary
            </button>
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
                            <th class="pb-4 font-semibold text-slate-600">Month/Year</th>
                            <th class="pb-4 font-semibold text-slate-600">Basic Salary</th>
                            <th class="pb-4 font-semibold text-slate-600">Deductions</th>
                            <th class="pb-4 font-semibold text-slate-600">Total Salary</th>
                            <th class="pb-4 font-semibold text-slate-600">Status</th>
                            <th class="pb-4 font-semibold text-slate-600 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($salaryCalculations as $calculation)
                        <tr class="group hover:bg-slate-50 transition-colors">
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold">
                                        {{ substr($calculation->staff->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $calculation->staff->user->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $calculation->staff->employee_id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 text-sm text-slate-600">
                                {{ date('F Y', mktime(0, 0, 0, $calculation->month, 1, $calculation->year)) }}
                            </td>
                            <td class="py-4 text-sm font-semibold text-slate-800">
                                ${{ number_format($calculation->basic_salary, 2) }}
                            </td>
                            <td class="py-4 text-sm text-red-600">
                                -${{ number_format($calculation->deductions, 2) }}
                            </td>
                            <td class="py-4 text-sm font-bold text-green-600">
                                ${{ number_format($calculation->total_salary, 2) }}
                            </td>
                            <td class="py-4">
                                @if($calculation->status === 'pending')
                                    <span class="px-3 py-1 bg-yellow-50 text-yellow-600 text-xs font-bold rounded-full">Pending</span>
                                @elseif($calculation->status === 'forwarded')
                                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-full">Forwarded</span>
                                @else
                                    <span class="px-3 py-1 bg-green-50 text-green-600 text-xs font-bold rounded-full">Paid</span>
                                @endif
                            </td>
                            <td class="py-4 text-right">
                                @if($calculation->status === 'pending')
                                    <button wire:click="forwardToAccountant({{ $calculation->id }})" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold rounded-lg transition-colors">
                                        Forward to Accountant
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $salaryCalculations->links() }}
            </div>
        </div>

        <!-- Calculate Salary Modal -->
        @if($isModalOpen)
        <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full animate-fade-in">
                    <div class="bg-white px-8 pt-8 pb-6">
                        <h3 class="text-xl font-bold text-slate-800 mb-6" id="modal-title">
                            Calculate Salary
                        </h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Staff Member</label>
                                <select wire:model.live="selectedStaffId" wire:change="calculateSalary" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                    <option value="">Select staff member</option>
                                    @foreach($staffMembers as $staff)
                                        <option value="{{ $staff->id }}">{{ $staff->user->name }} ({{ $staff->employee_id }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Month</label>
                                    <select wire:model.live="selectedMonth" wire:change="calculateSalary" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}">{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Year</label>
                                    <select wire:model.live="selectedYear" wire:change="calculateSalary" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                                        @for($i = date('Y') - 1; $i <= date('Y') + 1; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Basic Salary</label>
                                <input wire:model="basicSalary" type="number" step="0.01" readonly class="w-full px-4 py-2 bg-slate-100 border border-slate-200 rounded-xl">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Allowances</label>
                                <input wire:model.live="allowances" wire:change="calculateSalary" type="number" step="0.01" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Deductions (Auto-calculated from absences)</label>
                                <input wire:model="deductions" type="number" step="0.01" readonly class="w-full px-4 py-2 bg-slate-100 border border-slate-200 rounded-xl">
                            </div>

                            <div class="bg-indigo-50 p-4 rounded-xl">
                                <label class="block text-sm font-semibold text-indigo-700 mb-1">Total Salary</label>
                                <p class="text-2xl font-bold text-indigo-600">${{ number_format($totalSalary ?? 0, 2) }}</p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Notes (Optional)</label>
                                <textarea wire:model="notes" rows="3" class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-8 py-6 flex justify-end gap-3">
                        <button wire:click="closeModal" class="px-6 py-2 text-slate-600 font-semibold hover:text-slate-800 transition-colors">
                            Cancel
                        </button>
                        <button wire:click="saveSalaryCalculation" class="btn-primary">
                            Save Calculation
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
