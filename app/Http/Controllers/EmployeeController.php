<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    // عرض الموظفين
    public function index()
    {
        $employees = Employee::with([
            'branch',
            'department',
            'job',
        ])->get();

        return view('employees.index', compact('employees'));
    }

    // صفحة إضافة موظف
    public function create()
    {
        $branches = Branch::all();

        $departments = Department::all();

        $jobs = Job::all();

        return view('employees.create', compact(
            'branches',
            'departments',
            'jobs'
        ));
    }

    // حفظ الموظف

    public function store(Request $request)
    {
        $request->validate([
            'employee_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'required|exists:departments,id',
            'job_id' => 'required|exists:company_jobs,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('employees', 'public');
        }

        Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'تم إضافة الموظف بنجاح');
    }

    // فتح صفحة تعديل الموظف
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        $branches = Branch::all();
        $departments = Department::all();
        $jobs = Job::all();

        return view('employees.edit', compact(
            'employee',
            'branches',
            'departments',
            'jobs'
        ));
    }

    // تحديث بيانات الموظف
    public function update(Request $request, $id)
    {
        $request->validate([
            'employee_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'required|exists:departments,id',
            'job_id' => 'required|exists:company_jobs,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $employee = Employee::findOrFail($id);

        $data = [
            'employee_name' => $request->employee_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'branch_id' => $request->branch_id,
            'department_id' => $request->department_id,
            'job_id' => $request->job_id,
        ];

        if ($request->hasFile('image')) {
            $oldImage = $employee->image;
            $data['image'] = $request->file('image')->store('employees', 'public');
            $employee->update($data);

            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            $employee->update($data);
        }

        return redirect()->route('employees.index')
            ->with('success', 'تم تعديل بيانات الموظف بنجاح');
    }

    // حذف الموظف
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'تم حذف الموظف بنجاح');
    }
}
