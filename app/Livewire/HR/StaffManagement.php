<?php

namespace App\Livewire\HR;

use Livewire\Component;

use App\Models\Staff;
use App\Models\User;
use Livewire\WithPagination;

class StaffManagement extends Component
{
    use WithPagination;

    public $name, $username, $email, $password, $employee_id, $designation, $joining_date, $salary, $role, $staffId;
    public $isModalOpen = false;
    public $search = '';

    protected function rules()
    {
        return [
            'name' => 'required|string|min:3',
            'username' => 'required|string|min:3|unique:users,username,' . ($this->staffId ? Staff::find($this->staffId)->user_id : ''),
            'email' => 'required|email|unique:users,email,' . ($this->staffId ? Staff::find($this->staffId)->user_id : ''),
            'password' => $this->staffId ? 'nullable|string|min:8' : 'required|string|min:8',
            'employee_id' => 'required|unique:staff,employee_id,' . $this->staffId,
            'designation' => 'required|in:Faculty/Teacher,Accountant,Networking,IT,Administration,HR',
            'joining_date' => 'required|date',
            'salary' => 'required|numeric',
        ];
    }

    public function render()
    {
        $staffMembers = Staff::with('user')
            ->whereHas('user', function($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orWhere('employee_id', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.h-r.staff-management', [
            'staffMembers' => $staffMembers,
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
        $this->username = '';
        $this->email = '';
        $this->password = '';
        $this->employee_id = '';
        $this->designation = '';
        $this->joining_date = '';
        $this->salary = '';
        $this->role = '';
        $this->staffId = null;
    }

    public function store()
    {
        $this->validate();

        $roleMapping = [
            'Faculty/Teacher' => 'faculty',
            'Accountant' => 'accountant',
            'Networking' => 'it_networking',
            'IT' => 'it_networking',
            'Administration' => 'staff',
            'HR' => 'hr_manager',
        ];

        $assignedRole = $roleMapping[$this->designation] ?? 'staff';

        if ($this->staffId) {
            $staff = Staff::findOrFail($this->staffId);
            $user = $staff->user;
            
            $userData = [
                'name' => $this->name,
                'username' => $this->username,
                'email' => $this->email,
                'role' => $assignedRole,
            ];

            if ($this->password) {
                $userData['password'] = \Illuminate\Support\Facades\Hash::make($this->password);
            }

            $user->update($userData);
            $user->syncRoles([$assignedRole]);

            $staff->update([
                'employee_id' => $this->employee_id,
                'designation' => $this->designation,
                'joining_date' => $this->joining_date,
                'salary' => $this->salary,
            ]);

            session()->flash('message', 'Staff member updated successfully.');
        } else {
            $user = User::create([
                'name' => $this->name,
                'username' => $this->username,
                'email' => $this->email,
                'password' => \Illuminate\Support\Facades\Hash::make($this->password),
                'role' => $assignedRole,
            ]);

            $user->assignRole($assignedRole);

            Staff::create([
                'user_id' => $user->id,
                'employee_id' => $this->employee_id,
                'designation' => $this->designation,
                'joining_date' => $this->joining_date,
                'salary' => $this->salary,
            ]);

            session()->flash('message', 'Staff member added successfully.');
        }

        $this->closeModal();
        $this->resetFields();
    }

    public function edit($id)
    {
        $staff = Staff::with('user')->findOrFail($id);
        $this->staffId = $id;
        $this->name = $staff->user->name;
        $this->username = $staff->user->username;
        $this->email = $staff->user->email;
        $this->employee_id = $staff->employee_id;
        $this->designation = $staff->designation;
        $this->joining_date = $staff->joining_date->format('Y-m-d');
        $this->salary = $staff->salary;
        $this->role = $staff->user->roles->first()?->name ?? 'staff';
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        $staff = Staff::find($id);
        $staff->user->delete(); // This will cascade delete staff due to DB constraint
        session()->flash('message', 'Staff member deleted successfully.');
    }
}
