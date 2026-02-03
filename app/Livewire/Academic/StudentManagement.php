<?php

namespace App\Livewire\Academic;

use Livewire\Component;

use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\ParentModel;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class StudentManagement extends Component
{
    use WithPagination;

    public $name, $email, $username, $password, $admission_number, $roll_number, $date_of_birth, $gender, $address, $class_id, $section_id, $studentId;
    public $faculty_id, $batch_code, $phone_number, $timing, $days;
    public $isModalOpen = false;
    public $search = '';

    protected function rules()
    {
        return [
            'name' => 'required|string|min:3',
            'email' => 'required|email|unique:users,email,' . ($this->studentId ? Student::find($this->studentId)->user_id : ''),
            'username' => 'required|unique:users,username,' . ($this->studentId ? Student::find($this->studentId)->user_id : ''),
            'password' => $this->studentId ? 'nullable|min:6' : 'required|min:6',
            'admission_number' => 'required|unique:students,admission_number,' . $this->studentId,
            'roll_number' => 'required',
            'date_of_birth' => 'required|date',
            'gender' => 'required',
            'class_id' => 'required',
            'section_id' => 'required',
            'faculty_id' => 'required',
            'batch_code' => 'required',
            'phone_number' => 'required',
            'timing' => 'required',
            'days' => 'required|in:MWF,TTS',
        ];
    }

    public function render()
    {
        $query = Student::with(['user', 'schoolClass', 'section', 'faculty']);

        // Filter by search
        $query->where(function($q) {
            $q->whereHas('user', function($userQuery) {
                $userQuery->where('name', 'like', '%' . $this->search . '%');
            })
            ->orWhere('admission_number', 'like', '%' . $this->search . '%')
            ->orWhere('batch_code', 'like', '%' . $this->search . '%');
        });

        // Filter for teachers
        if (auth()->user()->isTeacher()) {
            $sectionIds = auth()->user()->timetables()->pluck('section_id')->unique();
            $query->whereIn('section_id', $sectionIds);
        }

        $students = $query->paginate(10);

        $classes = SchoolClass::all();
        $sections = Section::where('class_id', $this->class_id)->get();
        $faculties = User::role('teacher')->get();

        return view('livewire.academic.student-management', [
            'students' => $students,
            'classes' => $classes,
            'sections' => $sections,
            'faculties' => $faculties,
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



    public function store()
    {
        $this->validate();

        // Check batch limit (max 10 students per batch)
        $batchCount = Student::where('batch_code', $this->batch_code)
            ->when($this->studentId, function($q) {
                $q->where('id', '!=', $this->studentId);
            })
            ->count();

        if ($batchCount >= 10) {
            $this->addError('batch_code', 'This batch is full (max 10 students).');
            return;
        }

        if ($this->studentId) {
            $student = Student::findOrFail($this->studentId);
            $user = $student->user;
            $user->update([
                'name' => $this->name,
                'email' => $this->email,
                'username' => $this->username,
            ]);

            if ($this->password) {
                $user->update(['password' => Hash::make($this->password)]);
            }

            $student->update([
                'admission_number' => $this->admission_number,
                'roll_number' => $this->roll_number,
                'date_of_birth' => $this->date_of_birth,
                'gender' => $this->gender,
                'address' => $this->address,
                'class_id' => $this->class_id,
                'section_id' => $this->section_id,
                'faculty_id' => $this->faculty_id,
                'batch_code' => $this->batch_code,
                'phone_number' => $this->phone_number,
                'timing' => $this->timing,
                'days' => $this->days,
            ]);

            session()->flash('message', 'Student updated successfully.');
        } else {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'username' => $this->username,
                'password' => Hash::make($this->password),
                'role' => 'student',
            ]);

            $user->assignRole('student');

            Student::create([
                'user_id' => $user->id,
                'admission_number' => $this->admission_number,
                'roll_number' => $this->roll_number,
                'date_of_birth' => $this->date_of_birth,
                'gender' => $this->gender,
                'address' => $this->address,
                'class_id' => $this->class_id,
                'section_id' => $this->section_id,
                'faculty_id' => $this->faculty_id,
                'batch_code' => $this->batch_code,
                'phone_number' => $this->phone_number,
                'timing' => $this->timing,
                'days' => $this->days,
            ]);

            session()->flash('message', 'Student registered successfully.');
        }

        $this->closeModal();
        $this->resetFields();
    }

    public function edit($id)
    {
        $student = Student::with('user')->findOrFail($id);
        $this->studentId = $id;
        $this->name = $student->user->name;
        $this->email = $student->user->email;
        $this->username = $student->user->username;
        $this->admission_number = $student->admission_number;
        $this->roll_number = $student->roll_number;
        $this->date_of_birth = $student->date_of_birth;
        $this->gender = $student->gender;
        $this->address = $student->address;
        $this->class_id = $student->class_id;
        $this->section_id = $student->section_id;
        $this->faculty_id = $student->faculty_id;
        $this->batch_code = $student->batch_code;
        $this->phone_number = $student->phone_number;
        $this->timing = $student->timing;
        $this->days = $student->days;
        $this->isModalOpen = true;
    }

    private function resetFields()
    {
        $this->name = '';
        $this->email = '';
        $this->username = '';
        $this->password = '';
        $this->admission_number = '';
        $this->roll_number = '';
        $this->date_of_birth = '';
        $this->gender = '';
        $this->address = '';
        $this->class_id = '';
        $this->section_id = '';
        $this->faculty_id = '';
        $this->batch_code = '';
        $this->phone_number = '';
        $this->timing = '';
        $this->days = '';
        $this->studentId = null;
    }
}
