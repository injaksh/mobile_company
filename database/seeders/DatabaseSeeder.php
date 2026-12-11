<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Job;
use App\Models\SalaryMonth;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['role' => 'admin'],
            ['name' => 'Admin', 'email' => 'admin@mobile-company.test', 'password' => 'Admin@12345']
        );

        User::firstOrCreate(
            ['role' => 'salaryEditor'],
            ['name' => 'Salary Editor', 'email' => 'salary.editor@mobile-company.test', 'password' => 'Editor@12345']
        );

        $branches = [];
        foreach ([
            ['فرع الجيزة', 'الجيزة'],
            ['فرع طنطا', 'طنطا'],
            ['فرع المنصورة', 'المنصورة'],
        ] as [$branchName, $address]) {
            $branches[] = Branch::firstOrCreate(['branch_name' => $branchName], ['address' => $address]);
        }

        $departments = [];
        foreach (['التسويق', 'الموارد البشرية', 'المشتريات'] as $departmentName) {
            $departments[] = Department::firstOrCreate(['department_name' => $departmentName]);
        }

        $jobs = [];
        foreach (['محاسب فرع', 'مسؤول مخازن', 'مشرف مبيعات'] as $jobName) {
            $jobs[] = Job::firstOrCreate(['job_name' => $jobName]);
        }

        $employeeNames = [
            'حسام فتحي', 'أشرف ناصر', 'مازن عاطف', 'باسم فؤاد', 'سامي رجب',
            'فادي نبيل', 'ياسر صبري', 'عادل صادق', 'جمال فاروق', 'وليد أمين',
            'زياد سعيد', 'رامز طه', 'نبيل جابر', 'شادي عمار', 'إيهاب زكي',
        ];

        foreach ($employeeNames as $index => $employeeName) {
            Employee::firstOrCreate(
                ['phone' => '01110000'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'employee_name' => $employeeName,
                    'branch_id' => $branches[$index % count($branches)]->id,
                    'department_id' => $departments[$index % count($departments)]->id,
                    'job_id' => $jobs[$index % count($jobs)]->id,
                ]
            );
        }

        SalaryMonth::firstOrCreate(
            ['month_name' => strtolower(now()->format('M-Y'))],
            ['opened' => false]
        );
    }
}
