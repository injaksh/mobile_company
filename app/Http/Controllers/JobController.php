<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    // عرض الوظائف
    public function index()
    {
        $jobs = Job::all();

        return view('jobs.index', compact('jobs'));
    }

    // صفحة إضافة وظيفة
    public function create()
    {
        return view('jobs.create');
    }

    // حفظ الوظيفة
    public function store(Request $request)
    {
        $request->validate([
            'job_name' => 'required|string|max:255',
        ]);

        Job::create([
            'job_name' => $request->job_name,
        ]);

        return redirect()->route('jobs.index')
            ->with('success', 'تم إضافة الوظيفة بنجاح');
    }

    // فتح صفحة تعديل الوظيفة
    public function edit($id)
    {
        $job = Job::findOrFail($id);

        return view('jobs.edit', compact('job'));
    }

    // تحديث بيانات الوظيفة
    public function update(Request $request, $id)
    {
        $request->validate([
            'job_name' => 'required|string|max:255',
        ]);

        $job = Job::findOrFail($id);

        $job->update([
            'job_name' => $request->job_name,
        ]);

        return redirect()->route('jobs.index')
            ->with('success', 'تم تعديل الوظيفة بنجاح');
    }

    // حذف الوظيفة
    public function destroy($id)
    {
        $job = Job::findOrFail($id);

        $job->delete();

        return redirect()->route('jobs.index')
            ->with('success', 'تم حذف الوظيفة بنجاح');
    }
}
