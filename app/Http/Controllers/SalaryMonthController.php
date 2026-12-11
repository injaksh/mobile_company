<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmployeeMonthlySalaryEmail;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmpSalary;
use App\Models\Job;
use App\Models\SalaryMonth;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalaryMonthController extends Controller
{
    public function index(Request $request): View
    {
        $salaryMonths = SalaryMonth::orderByDesc('id')->get();
        $openMonth = SalaryMonth::where('opened', true)->first();
        $selectedMonthId = $request->integer('month_id') ?: $openMonth?->id ?: $salaryMonths->first()?->id;
        $empSalaries = EmpSalary::with(['employee', 'salaryMonth'])
            ->when($selectedMonthId, fn (Builder $query) => $query->where('salary_month_id', $selectedMonthId))
            ->orderBy('id')
            ->get();

        return view('salary_months.index', compact('empSalaries', 'salaryMonths', 'openMonth', 'selectedMonthId'));
    }

    public function export(Request $request): StreamedResponse
    {
        $validated = $request->validate(['month_id' => 'required|exists:salary_months,id']);
        $salaryMonth = SalaryMonth::findOrFail($validated['month_id']);
        $salaries = EmpSalary::with('employee')->where('salary_month_id', $salaryMonth->id)->orderBy('id')->get();

        return response()->streamDownload(function () use ($salaries): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Employee Full Name', 'Salary']);
            foreach ($salaries as $salary) {
                fputcsv($output, [$salary->employee->employee_name, $salary->salary_amount]);
            }
            fclose($output);
        }, 'salaries-'.$salaryMonth->month_name.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function emailMonth(Request $request): RedirectResponse
    {
        $validated = $request->validate(['month_id' => 'required|exists:salary_months,id']);
        $salaryMonth = SalaryMonth::findOrFail($validated['month_id']);
        $salaries = EmpSalary::with('employee')->where('salary_month_id', $salaryMonth->id)->get();
        $queuedCount = 0;

        foreach ($salaries as $salary) {
            if ($salary->employee->email) {
                SendEmployeeMonthlySalaryEmail::dispatch($salary->id);
                $queuedCount++;
            }
        }

        $message = $queuedCount > 0
            ? "تمت إضافة {$queuedCount} رسالة إلى قائمة الإرسال"
            : 'لا يوجد موظفون لديهم بريد إلكتروني مسجل لهذا الشهر';

        return redirect()->route('salary_months.index', ['month_id' => $salaryMonth->id])->with('success', $message);
    }

    public function create(): View|RedirectResponse
    {
        $openMonth = SalaryMonth::where('opened', true)->first();
        if (! $openMonth) {
            return redirect()->route('salary_months.index')->with('error', 'لا يوجد شهر مفتوح لإضافة الرواتب');
        }

        $employees = Employee::whereDoesntHave('empSalaries', function (Builder $query) use ($openMonth) {
            $query->where('salary_month_id', $openMonth->id);
        })->get();

        return view('salary_months.create', compact('employees', 'openMonth'));
    }

    public function search(Request $request): View|RedirectResponse
    {
        $openMonth = SalaryMonth::where('opened', true)->first();
        if (! $openMonth) {
            return redirect()->route('salary_months.index')->with('error', 'لا يوجد شهر مفتوح لإضافة الرواتب');
        }

        $filters = $request->validate([
            'branch_id' => 'nullable|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'job_id' => 'nullable|exists:company_jobs,id',
            'name' => 'nullable|string|max:255',
            'without_salary' => 'nullable|boolean',
        ]);
        $employees = null;
        if ($request->boolean('searched') || $request->hasAny(['branch_id', 'department_id', 'job_id', 'name', 'without_salary'])) {
            $employees = Employee::with(['job', 'empSalaries' => function ($query) use ($openMonth) {
                $query->where('salary_month_id', $openMonth->id);
            }])->when($request->filled('branch_id'), fn (Builder $query) => $query->where('branch_id', $filters['branch_id']))
                ->when($request->filled('department_id'), fn (Builder $query) => $query->where('department_id', $filters['department_id']))
                ->when($request->filled('job_id'), fn (Builder $query) => $query->where('job_id', $filters['job_id']))
                ->when($request->filled('name'), fn (Builder $query) => $query->where('employee_name', 'like', '%'.$filters['name'].'%'))
                ->when($request->boolean('without_salary'), fn (Builder $query) => $query->whereDoesntHave('empSalaries', fn (Builder $salaryQuery) => $salaryQuery->where('salary_month_id', $openMonth->id)))
                ->orderBy('employee_name')->get();
        }

        return view('salary_months.search', [
            'openMonth' => $openMonth,
            'employees' => $employees,
            'branches' => Branch::orderBy('branch_name')->get(),
            'departments' => Department::orderBy('department_name')->get(),
            'jobs' => Job::orderBy('job_name')->get(),
        ]);
    }

    public function bulkUpdate(Request $request): RedirectResponse
    {
        $openMonth = SalaryMonth::where('opened', true)->first();
        if (! $openMonth) {
            return redirect()->route('salary_months.index')->with('error', 'لا يوجد شهر مفتوح لإضافة الرواتب');
        }

        $validated = $request->validate([
            'salaries' => 'required|array|min:1',
            'salaries.*.employee_id' => 'required|exists:employees,id',
            'salaries.*.salary_amount' => 'nullable|numeric|min:0',
        ]);

        foreach ($validated['salaries'] as $salary) {
            if ($salary['salary_amount'] === null || $salary['salary_amount'] === '') {
                continue;
            }

            EmpSalary::updateOrCreate(
                ['emp_id' => $salary['employee_id'], 'salary_month_id' => $openMonth->id],
                ['salary_amount' => $salary['salary_amount']]
            );
        }

        return redirect()->route('salary_months.index')->with('success', 'تم حفظ رواتب الموظفين بنجاح');
    }

    public function store(Request $request): RedirectResponse
    {
        $openMonth = SalaryMonth::where('opened', true)->first();
        if (! $openMonth) {
            return redirect()->route('salary_months.index')->with('error', 'لا يوجد شهر مفتوح لإضافة الرواتب');
        }

        $validated = $request->validate([
            'emp_id' => [
                'required',
                'exists:employees,id',
                Rule::unique('emp_salaries', 'emp_id')->where('salary_month_id', $openMonth->id),
            ],
            'salary_amount' => 'required|numeric|min:0',
        ]);

        EmpSalary::create([
            'emp_id' => $validated['emp_id'],
            'salary_month_id' => $openMonth->id,
            'salary_amount' => $validated['salary_amount'],
        ]);

        return redirect()->route('salary_months.index')->with('success', 'تم إضافة الراتب بنجاح');
    }

    public function openMonth(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $monthName = strtolower(Carbon::create((int) $validated['year'], (int) $validated['month'], 1)->format('M-Y'));
        SalaryMonth::query()->update(['opened' => false]);
        SalaryMonth::updateOrCreate(
            ['month_name' => $monthName],
            ['opened' => true]
        );

        return redirect()->route('salary_months.index')->with('success', 'تم فتح الشهر للإيديتور');
    }

    public function edit(EmpSalary $empSalary): View|RedirectResponse
    {
        if (! $empSalary->salaryMonth->opened) {
            return redirect()->route('salary_months.index')->with('error', 'يمكن تعديل رواتب الشهر المفتوح فقط');
        }

        return view('salary_months.edit', compact('empSalary'));
    }

    public function update(Request $request, EmpSalary $empSalary): RedirectResponse
    {
        if (! $empSalary->salaryMonth->opened) {
            return redirect()->route('salary_months.index')->with('error', 'يمكن تعديل رواتب الشهر المفتوح فقط');
        }

        $validated = $request->validate([
            'salary_amount' => 'required|numeric|min:0',
        ]);

        $empSalary->update(['salary_amount' => $validated['salary_amount']]);

        return redirect()->route('salary_months.index')->with('success', 'تم تعديل الراتب بنجاح');
    }

    public function destroy(EmpSalary $empSalary): RedirectResponse
    {
        if (! $empSalary->salaryMonth->opened) {
            return redirect()->route('salary_months.index')->with('error', 'يمكن حذف رواتب الشهر المفتوح فقط');
        }

        $empSalary->delete();

        return redirect()->route('salary_months.index')->with('success', 'تم حذف الراتب بنجاح');
    }
}
