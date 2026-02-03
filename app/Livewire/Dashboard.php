<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Student;
use App\Models\Staff;
use App\Models\Transaction;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public function render()
    {
        $totalStudents = Student::count();
        $totalStaff = User::role('staff')->count(); // Or Staff::count() if that's the model
        $monthlyRevenue = Transaction::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');
        
        $upcomingExamsCount = Exam::where('start_date', '>=', now())->count();

        $recentActivity = collect();

        // Add recent students
        Student::with('user', 'schoolClass', 'section')
            ->latest()
            ->take(3)
            ->get()
            ->each(function($student) use ($recentActivity) {
                $recentActivity->push([
                    'type' => 'student',
                    'title' => 'New student registered',
                    'description' => $student->user->name . ' was added to ' . $student->schoolClass->name . '-' . $student->section->name,
                    'time' => $student->created_at->diffForHumans(),
                    'icon' => 'user-plus',
                    'color' => 'blue'
                ]);
            });

        // Add recent transactions
        Transaction::latest()
            ->take(3)
            ->get()
            ->each(function($transaction) use ($recentActivity) {
                $recentActivity->push([
                    'type' => 'fee',
                    'title' => 'Fee payment received',
                    'description' => 'Payment of $' . $transaction->amount . ' received',
                    'time' => $transaction->created_at->diffForHumans(),
                    'icon' => 'dollar-sign',
                    'color' => 'green'
                ]);
            });

        $recentActivity = $recentActivity->sortByDesc('time')->take(5);

        // Fetch student batches for admin
        $studentBatches = [];
        if (auth()->user()->isAdmin()) {
            $studentBatches = Student::with('faculty')
                ->select('batch_code', 'faculty_id', DB::raw('count(*) as student_count'))
                ->groupBy('batch_code', 'faculty_id')
                ->get();
        }

        return view('livewire.dashboard', [
            'totalStudents' => $totalStudents,
            'totalStaff' => $totalStaff,
            'monthlyRevenue' => $monthlyRevenue,
            'upcomingExamsCount' => $upcomingExamsCount,
            'recentActivity' => $recentActivity,
            'studentBatches' => $studentBatches,
        ]);
    }
}
