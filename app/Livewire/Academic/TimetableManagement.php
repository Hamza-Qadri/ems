<?php

namespace App\Livewire\Academic;

use Livewire\Component;

use Livewire\WithPagination;
use App\Models\Timetable;
use App\Models\Section;
use App\Models\Subject;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Auth;

class TimetableManagement extends Component
{
    use WithPagination;

    public $section_id, $subject_id, $day_of_week, $start_time, $end_time, $room_number, $type = 'regular', $timetableId;
    public $isModalOpen = false;
    public $search = '';

    protected $rules = [
        'section_id' => 'required',
        'subject_id' => 'required',
        'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
        'start_time' => 'required',
        'end_time' => 'required',
        'type' => 'required|in:regular,extra',
    ];

    public function render()
    {
        $query = Timetable::with(['section.schoolClass', 'subject', 'teacher']);

        // Faculty can only see their own schedule
        if (Auth::user()->hasRole('faculty')) {
            $query->where('teacher_id', Auth::id());
        }

        $timetables = $query->paginate(10);
        $sections = Section::with('schoolClass')->get();
        $subjects = Subject::all();

        return view('livewire.academic.timetable-management', [
            'timetables' => $timetables,
            'sections' => $sections,
            'subjects' => $subjects,
        ]);
    }

    public function openModal()
    {
        $this->resetFields();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    private function resetFields()
    {
        $this->section_id = '';
        $this->subject_id = '';
        $this->day_of_week = '';
        $this->start_time = '';
        $this->end_time = '';
        $this->room_number = '';
        $this->type = 'regular';
        $this->timetableId = null;
    }

    public function store()
    {
        $this->validate();

        Timetable::updateOrCreate(['id' => $this->timetableId], [
            'section_id' => $this->section_id,
            'subject_id' => $this->subject_id,
            'teacher_id' => Auth::id(), // Faculty scheduling their own classes
            'day_of_week' => $this->day_of_week,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'room_number' => $this->room_number,
            'type' => $this->type,
        ]);

        session()->flash('message', $this->timetableId ? 'Schedule updated successfully.' : 'Class scheduled successfully.');
        $this->closeModal();
        $this->resetFields();
    }

    public function edit($id)
    {
        $timetable = Timetable::findOrFail($id);
        
        // Ensure faculty can only edit their own schedule
        if (Auth::user()->hasRole('faculty') && $timetable->teacher_id !== Auth::id()) {
            abort(403);
        }

        $this->timetableId = $id;
        $this->section_id = $timetable->section_id;
        $this->subject_id = $timetable->subject_id;
        $this->day_of_week = $timetable->day_of_week;
        $this->start_time = $timetable->start_time;
        $this->end_time = $timetable->end_time;
        $this->room_number = $timetable->room_number;
        $this->type = $timetable->type;
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        $timetable = Timetable::findOrFail($id);

        // Ensure faculty can only delete their own schedule
        if (Auth::user()->hasRole('faculty') && $timetable->teacher_id !== Auth::id()) {
            abort(403);
        }

        $timetable->delete();
        session()->flash('message', 'Schedule deleted successfully.');
    }
}
