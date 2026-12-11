<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    // عرض كل الفروع
    public function index()
    {
        $branches = Branch::all();

        return view('branches.index', compact('branches'));
    }

    // فتح صفحة إضافة فرع
    public function create()
    {
        return view('branches.create');
    }

    // حفظ الفرع في قاعدة البيانات
    public function store(Request $request)
    {
        $request->validate([
            'branch_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ], [
            'branch_name.required' => 'اسم الفرع مطلوب',
            'branch_name.string' => 'اسم الفرع لازم يكون نص',
            'branch_name.max' => 'اسم الفرع طويل جدًا',

            'address.required' => 'عنوان الفرع مطلوب',
            'address.string' => 'العنوان لازم يكون نص',
            'address.max' => 'العنوان طويل جدًا',
        ]);

        Branch::create([
            'branch_name' => $request->branch_name,
            'address' => $request->address,
        ]);

        return redirect()
            ->route('branches.index')
            ->with('success', 'تم إضافة الفرع بنجاح');
    }

    // فتح صفحة تعديل الفرع
    public function edit($id)
    {
        $branch = Branch::findOrFail($id);

        return view('branches.edit', compact('branch'));
    }

    // حفظ التعديلات
    public function update(Request $request, $id)
    {
        $request->validate([
            'branch_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ], [
            'branch_name.required' => 'اسم الفرع مطلوب',
            'address.required' => 'عنوان الفرع مطلوب',
        ]);

        $branch = Branch::findOrFail($id);

        $branch->update([
            'branch_name' => $request->branch_name,
            'address' => $request->address,
        ]);

        return redirect()
            ->route('branches.index')
            ->with('success', 'تم تعديل بيانات الفرع بنجاح');
    }

    // حذف فرع
    public function destroy($id)
    {
        $branch = Branch::findOrFail($id);

        $branch->delete();

        return redirect()
            ->route('branches.index')
            ->with('success', 'تم حذف الفرع بنجاح');
    }


}
