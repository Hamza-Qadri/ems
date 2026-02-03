<?php

namespace App\Livewire\Academic;

use Livewire\Component;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Section;
use Livewire\WithPagination;

class ExamManagement extends Component
{
    use WithPagination;

    public $name, $description, $date, $class_id, $section_id, $total_marks, $examId;
    public $isModalOpen = false;
    public $isMarkingModalOpen = false;
    public $marksData = []; // student_id => ['marks_obtained' => x, 'practical_marks' => y, 'remarks' => z]
    public $search = '';

    protected $rules = [
        'name' => 'required',
        'date' => 'required|date',
        'class_id' => 'required',
        'section_id' => 'required',
        'total_marks' => 'required|numeric',
    ];

    public function render()
    {
        $exams = Exam::with(['schoolClass', 'section'])
            ->where('name', 'like', '%' . $this->search . '%')
            ->paginate(10);

        $classes = SchoolClass::all();
        $sections = Section::where('class_id', $this->class_id)->get();

        return view('livewire.academic.exam-management', [
            'exams' => $exams,
            'classes' => $classes,
            'sections' => $sections,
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
        $this->name = '';
        $this->description = '';
        $this->date = '';
        $this->class_id = '';
        $this->section_id = '';
        $this->total_marks = '';
        $this->examId = null;
    }

    public function store()
    {
        $this->validate();

        Exam::updateOrCreate(['id' => $this->examId], [
            'name' => $this->name,
            'description' => $this->description,
            'date' => $this->date,
            'class_id' => $this->class_id,
            'section_id' => $this->section_id,
            'total_marks' => $this->total_marks,
        ]);

        session()->flash('message', $this->examId ? 'Exam updated successfully.' : 'Exam created successfully.');
        $this->closeModal();
        $this->resetFields();
    }

    public function edit($id)
    {
        $exam = Exam::findOrFail($id);
        $this->examId = $id;
        $this->name = $exam->name;
        $this->description = $exam->description;
        $this->date = $exam->date;
        $this->class_id = $exam->class_id;
        $this->section_id = $exam->section_id;
        $this->total_marks = $exam->total_marks;
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        Exam::find($id)->delete();
        session()->flash('message', 'Exam deleted successfully.');
    }

    public function openMarkingModal($id)
    {
        $exam = Exam::findOrFail($id);
        $this->examId = $id;
        $this->total_marks = $exam->total_marks;
        
        $students = Student::with('user')
            ->where('class_id', $exam->class_id)
            ->where('section_id', $exam->section_id)
            ->get();
        
        $existingMarks = Mark::where('exam_id', $id)
            ->get()
            ->keyBy('student_id');
        
        $this->marksData = [];
        foreach ($students as $student) {
            $mark = $existingMarks->get($student->id);
            $this->marksData[$student->id] = [
                'marks_obtained' => $mark->marks_obtained ?? 0,
                'practical_marks' => $mark->practical_marks ?? 0,
                'remarks' => $mark->remarks ?? '',
            ];
        }
        
        $this->isMarkingModalOpen = true;
    }

    public function saveMarks()
    {
        foreach ($this->marksData as $studentId => $data) {
            Mark::updateOrCreate(
                ['exam_id' => $this->examId, 'student_id' => $studentId],
                [
                    'marks_obtained' => $data['marks_obtained'],
                    'practical_marks' => $data['practical_marks'],
                    'remarks' => $data['remarks'],
                ]
            );
        }

        session()->flash('message', 'Marks saved successfully.');
        $this->isMarkingModalOpen = false;
    }
}
