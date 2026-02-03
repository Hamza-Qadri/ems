<?php

namespace App\Livewire\Finance;

use Livewire\Component;

use App\Models\Fee;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Transaction;
use Livewire\WithPagination;

class FeeManagement extends Component
{
    use WithPagination;

    public $student_id, $class_id, $amount, $due_date, $description, $feeId;
    public $isModalOpen = false;
    public $isPaymentModalOpen = false;
    public $payment_method = 'cash';
    public $search = '';

    protected $rules = [
        'student_id' => 'required',
        'class_id' => 'required',
        'amount' => 'required|numeric',
        'due_date' => 'required|date',
    ];

    public function render()
    {
        $fees = Fee::with(['student.user', 'schoolClass'])
            ->whereHas('student.user', function($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        $classes = SchoolClass::all();
        $students = Student::with('user')->where('class_id', $this->class_id)->get();

        return view('livewire.finance.fee-management', [
            'fees' => $fees,
            'classes' => $classes,
            'students' => $students,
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
        $this->student_id = '';
        $this->class_id = '';
        $this->amount = '';
        $this->due_date = '';
        $this->description = '';
        $this->feeId = null;
    }

    public function store()
    {
        $this->validate();

        Fee::updateOrCreate(['id' => $this->feeId], [
            'student_id' => $this->student_id,
            'class_id' => $this->class_id,
            'amount' => $this->amount,
            'due_date' => $this->due_date,
            'description' => $this->description,
            'status' => 'unpaid',
        ]);

        session()->flash('message', $this->feeId ? 'Fee updated successfully.' : 'Fee generated successfully.');
        $this->closeModal();
        $this->resetFields();
    }

    public function edit($id)
    {
        $fee = Fee::findOrFail($id);
        $this->feeId = $id;
        $this->student_id = $fee->student_id;
        $this->class_id = $fee->class_id;
        $this->amount = $fee->amount;
        $this->due_date = $fee->due_date;
        $this->description = $fee->description;
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        Fee::find($id)->delete();
        session()->flash('message', 'Fee deleted successfully.');
    }

    public function openPaymentModal($id)
    {
        $this->feeId = $id;
        $this->isPaymentModalOpen = true;
    }

    public function processPayment()
    {
        $fee = Fee::findOrFail($this->feeId);
        
        Transaction::create([
            'fee_id' => $fee->id,
            'amount' => $fee->amount,
            'payment_method' => $this->payment_method,
            'transaction_id' => 'TRX-' . strtoupper(uniqid()),
            'status' => 'success',
        ]);

        $fee->update(['status' => 'paid']);

        session()->flash('message', 'Payment processed successfully.');
        $this->isPaymentModalOpen = false;
    }
}
