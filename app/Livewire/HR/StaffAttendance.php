<?php

namespace App\Livewire\HR;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Staff;
use App\Models\Attendance;
use Carbon\Carbon;

class StaffAttendance extends Component
{
    use WithPagination;

    public $selectedDate;
    public $attendanceData = [];
    public $isModalOpen = false;

    public function mount()
    {
        $this->selectedDate = Carbon::today()->format('Y-m-d');
        $this->loadAttendance();
    }

    public function loadAttendance()
    {
        $staff = Staff::with('user')->get();
        
        foreach ($staff as $member) {
            $attendance = Attendance::where('attendable_type', Staff::class)
                ->where('attendable_id', $member->id)
                ->where('date', $this->selectedDate)
                ->first();

            $this->attendanceData[$member->id] = $attendance?->status ?? 'present';
        }
    }

    public function updatedSelectedDate()
    {
        $this->loadAttendance();
    }

    public function saveAttendance()
    {
        foreach ($this->attendanceData as $staffId => $status) {
            Attendance::updateOrCreate(
                [
                    'attendable_type' => Staff::class,
                    'attendable_id' => $staffId,
                    'date' => $this->selectedDate,
                ],
                [
                    'status' => $status,
                ]
            );
        }

        session()->flash('message', 'Attendance saved successfully.');
    }

    public function render()
    {
        $staffMembers = Staff::with('user')->paginate(15);
        
        return view('livewire.h-r.staff-attendance', [
            'staffMembers' => $staffMembers,
        ]);
    }
}
