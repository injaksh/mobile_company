<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    // عرض الأقسام
    public function index()
    {
        $departments = Department::all();

        return view('departments.index', compact('departments'));
    }

    // فتح صفحة إضافة قسم
    public function create()
    {
        return view('departments.create');
    }

    // حفظ القسم في قاعدة البيانات
    public function store(Request $request)
    {
        $request->validate([
            'department_name' => 'required|string|max:255',
        ]);

        Department::create([
            'department_name' => $request->department_name,
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'تم إضافة القسم بنجاح');
    }

    // فتح صفحة تعديل القسم
    public function edit($id)
    {
        $department = Department::findOrFail($id);

        return view('departments.edit', compact('department'));
    }

    // حفظ التعديلات
    public function update(Request $request, $id)
    {
        $request->validate([
            'department_name' => 'required|string|max:255',
        ]);

        $department = Department::findOrFail($id);

        $department->update([
            'department_name' => $request->department_name,
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'تم تعديل القسم بنجاح');
    }

    // حذف القسم
    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'تم حذف القسم بنجاح');
    }

}
