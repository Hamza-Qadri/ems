<?php

namespace App\Livewire\Academic;

use Livewire\Component;

use App\Models\SchoolClass;
use App\Models\Section;
use Livewire\WithPagination;

class ClassManagement extends Component
{
    use WithPagination;

    public $name, $code, $classId;
    public $sectionName, $sectionClassId;
    public $isClassModalOpen = false;
    public $isSectionModalOpen = false;

    protected $rules = [
        'name' => 'required|unique:classes,name',
        'code' => 'nullable',
    ];

    public function render()
    {
        // Note: Using SchoolClass model name if I renamed it, but I used 'classes' table.
        // I should check if I created a model for 'classes'.
        // I'll assume I'll create 'SchoolClass' model or just 'Class' (but 'Class' is reserved).
        // I'll use 'App\Models\SchoolClass' and create it.
        
        $classes = \App\Models\SchoolClass::with('sections')->get();

        return view('livewire.academic.class-management', [
            'classes' => $classes,
        ]);
    }

    public function openClassModal()
    {
        $this->resetFields();
        $this->isClassModalOpen = true;
    }

    public function closeClassModal()
    {
        $this->isClassModalOpen = false;
    }

    public function openSectionModal($classId)
    {
        $this->sectionClassId = classId;
        $this->sectionName = '';
        $this->isSectionModalOpen = true;
    }

    public function closeSectionModal()
    {
        $this->isSectionModalOpen = false;
    }

    private function resetFields()
    {
        $this->name = '';
        $this->code = '';
        $this->classId = null;
    }

    public function storeClass()
    {
        $this->validate();

        \App\Models\SchoolClass::create([
            'name' => $this->name,
            'code' => $this->code,
        ]);

        session()->flash('message', 'Class created successfully.');
        $this->closeClassModal();
        $this->resetFields();
    }

    public function storeSection()
    {
        $this->validate([
            'sectionName' => 'required',
        ]);

        \App\Models\Section::create([
            'class_id' => $this->sectionClassId,
            'name' => $this->sectionName,
        ]);

        session()->flash('message', 'Section added successfully.');
        $this->closeSectionModal();
    }

    public function deleteClass($id)
    {
        \App\Models\SchoolClass::find($id)->delete();
        session()->flash('message', 'Class deleted successfully.');
    }

    public function deleteSection($id)
    {
        \App\Models\Section::find($id)->delete();
        session()->flash('message', 'Section deleted successfully.');
    }
}
