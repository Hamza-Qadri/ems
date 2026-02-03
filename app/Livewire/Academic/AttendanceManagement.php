<?php

namespace App\Livewire\Academic;

use Livewire\Component;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Section;
use Livewire\WithPagination;

class AttendanceManagement extends Component
{
    use WithPagination;

    public $class_id, $section_id, $date;
    public $attendanceData = []; // student_id => status
    public $isMarking = false;

    public function mount()
    {
        $this->date = date('Y-m-d');
    }

    public function render()
    {
        $classes = SchoolClass::all();
        $sections = Section::where('class_id', $this->class_id)->get();
        
        $students = [];
        if ($this->class_id && $this->section_id) {
            $students = Student::with('user')
                ->where('class_id', $this->class_id)
                ->where('section_id', $this->section_id)
                ->get();
            
            // Load existing attendance if any
            $existingAttendance = Attendance::where('class_id', $this->class_id)
                ->where('section_id', $this->section_id)
                ->where('date', $this->date)
                ->get()
                ->pluck('status', 'student_id')
                ->toArray();
            
            foreach ($students as $student) {
                if (!isset($this->attendanceData[$student->id])) {
                    $this->attendanceData[$student->id] = $existingAttendance[$student->id] ?? 'present';
                }
            }
        }

        return view('livewire.academic.attendance-management', [
            'classes' => $classes,
            'sections' => $sections,
            'students' => $students,
        ]);
    }

    public function saveAttendance()
    {
        $this->validate([
            'class_id' => 'required',
            'section_id' => 'required',
            'date' => 'required|date',
        ]);

        foreach ($this->attendanceData as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'date' => $this->date,
                ],
                [
                    'class_id' => $this->class_id,
                    'section_id' => $this->section_id,
                    'status' => $status,
                ]
            );
        }

        session()->flash('message', 'Attendance saved successfully.');
    }
}
