<?php

namespace App\Jobs;

use App\Mail\EmployeeMonthlySalaryMail;
use App\Models\EmpSalary;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendEmployeeMonthlySalaryEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $empSalaryId) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $empSalary = EmpSalary::with(['employee', 'salaryMonth'])->findOrFail($this->empSalaryId);
        $employee = $empSalary->employee;

        if (! $employee->email) {
            return;
        }

        Mail::to($employee->email)->send(new EmployeeMonthlySalaryMail(
            $employee->employee_name,
            (string) $empSalary->salary_amount,
            $empSalary->salaryMonth->localized_month_name,
        ));
    }
}
