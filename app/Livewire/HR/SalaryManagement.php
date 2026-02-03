<?php

namespace App\Livewire\HR;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Staff;
use App\Models\SalaryCalculation;
use App\Models\Attendance;
use Carbon\Carbon;

class SalaryManagement extends Component
{
    use WithPagination;

    public $selectedStaffId;
    public $selectedMonth;
    public $selectedYear;
    public $basicSalary;
    public $allowances = 0;
    public $deductions = 0;
    public $totalSalary;
    public $notes;
    public $isModalOpen = false;
    public $calculationId;

    public function mount()
    {
        $this->selectedMonth = Carbon::now()->month;
        $this->selectedYear = Carbon::now()->year;
    }

    public function openCalculateModal($staffId = null)
    {
        $this->resetFields();
        
        if ($staffId) {
            $staff = Staff::findOrFail($staffId);
            $this->selectedStaffId = $staffId;
            $this->basicSalary = $staff->salary;
            $this->calculateSalary();
        }
        
        $this->isModalOpen = true;
    }

    public function calculateSalary()
    {
        if (!$this->selectedStaffId || !$this->selectedMonth || !$this->selectedYear) {
            return;
        }

        $staff = Staff::findOrFail($this->selectedStaffId);
        $this->basicSalary = $staff->salary;

        // Calculate deductions based on absences
        $absences = Attendance::where('attendable_type', Staff::class)
            ->where('attendable_id', $this->selectedStaffId)
            ->whereYear('date', $this->selectedYear)
            ->whereMonth('date', $this->selectedMonth)
            ->where('status', 'absent')
            ->count();

        $daysInMonth = Carbon::create($this->selectedYear, $this->selectedMonth)->daysInMonth;
        $perDaySalary = $this->basicSalary / $daysInMonth;
        $this->deductions = round($absences * $perDaySalary, 2);

        $this->totalSalary = $this->basicSalary + $this->allowances - $this->deductions;
    }

    public function saveSalaryCalculation()
    {
        $this->validate([
            'selectedStaffId' => 'required',
            'selectedMonth' => 'required|integer|min:1|max:12',
            'selectedYear' => 'required|integer',
            'basicSalary' => 'required|numeric',
            'allowances' => 'nullable|numeric',
            'deductions' => 'nullable|numeric',
        ]);

        SalaryCalculation::updateOrCreate(
            [
                'staff_id' => $this->selectedStaffId,
                'month' => $this->selectedMonth,
                'year' => $this->selectedYear,
            ],
            [
                'basic_salary' => $this->basicSalary,
                'allowances' => $this->allowances ?? 0,
                'deductions' => $this->deductions ?? 0,
                'total_salary' => $this->totalSalary,
                'notes' => $this->notes,
            ]
        );

        session()->flash('message', 'Salary calculation saved successfully.');
        $this->closeModal();
    }

    public function forwardToAccountant($id)
    {
        $calculation = SalaryCalculation::findOrFail($id);
        $calculation->update([
            'status' => 'forwarded',
            'forwarded_to_accountant_at' => now(),
            'forwarded_by' => auth()->id(),
        ]);

        session()->flash('message', 'Salary forwarded to accountant successfully.');
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetFields();
    }

    private function resetFields()
    {
        $this->selectedStaffId = null;
        $this->basicSalary = null;
        $this->allowances = 0;
        $this->deductions = 0;
        $this->totalSalary = null;
        $this->notes = null;
        $this->calculationId = null;
    }

    public function render()
    {
        $salaryCalculations = SalaryCalculation::with(['staff.user', 'forwardedBy'])
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->paginate(10);

        $staffMembers = Staff::with('user')->get();

        return view('livewire.h-r.salary-management', [
            'salaryCalculations' => $salaryCalculations,
            'staffMembers' => $staffMembers,
        ]);
    }
}
