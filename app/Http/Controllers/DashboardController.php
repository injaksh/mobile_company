<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmpSalary;
use App\Models\Job;
use App\Models\SalaryMonth;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $summary = [
            'employees' => Employee::count(),
            'branches' => Branch::count(),
            'departments' => Department::count(),
            'jobs' => Job::count(),
            'users' => User::count(),
        ];
        $openMonth = SalaryMonth::where('opened', true)->withCount('empSalaries')->first();
        $recentSalaries = EmpSalary::with(['employee.job', 'salaryMonth'])->latest()->take(5)->get();

        return view('dashboard', compact('summary', 'openMonth', 'recentSalaries'));
    }
}
