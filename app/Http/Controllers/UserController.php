<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // عرض جميع المستخدمين
    public function index()
    {
        $users = User::all();

        return view('users.index', compact('users'));
    }

    // عرض فورم إضافة مستخدم
    public function create()
    {
        return view('users.create');
    }

    // حفظ المستخدم الجديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,salaryEditor,none',
            'is_active' => 'sometimes|boolean',
        ]);

        User::create([
            ...$validated,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'تم إضافة المستخدم بنجاح');
    }

    // عرض فورم تعديل المستخدم
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // حفظ التعديلات
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required|in:admin,salaryEditor,none',
            'is_active' => 'sometimes|boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'تم تعديل بيانات المستخدم بنجاح');
    }

    // حذف المستخدم
    public function destroy(User $user)
    {
        // منع حذف الحساب المستخدم حاليًا
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')
                ->with('error', 'لا يمكنك حذف حسابك أثناء تسجيل الدخول به');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'تم حذف المستخدم بنجاح');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'لا يمكنك تعطيل حسابك أثناء تسجيل الدخول به');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return redirect()->route('users.index')->with('success', $user->is_active ? 'تم تفعيل المستخدم' : 'تم تعطيل المستخدم');
    }
}
