
@extends('layouts.app')

@section('title', 'إضافة مستخدم جديد')

@section('content')

<div class="container main-content">

    <div class="mb-4">
        <h2 class="fw-bold">إضافة مستخدم جديد</h2>
        <p class="text-muted">
            أدخل بيانات المستخدم وحدد صلاحياته داخل النظام
        </p>
    </div>

    <div class="card custom-card">
        <div class="card-body p-4">

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">اسم المستخدم</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        placeholder="أدخل اسم المستخدم"
                    >

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="example@email.com"
                    >

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">كلمة المرور</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="أدخل كلمة المرور"
                    >

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">نوع المستخدم</label>

                    <select
                        name="role"
                        class="form-select @error('role') is-invalid @enderror"
                    >
                        <option value="none" {{ old('role', 'none') == 'none' ? 'selected' : '' }}>
                            بدون صلاحيات
                        </option>

                        <option value="salaryEditor" {{ old('role') == 'salaryEditor' ? 'selected' : '' }}>
                            مسؤول الرواتب
                        </option>

                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                            مدير النظام
                        </option>
                    </select>

                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        حفظ المستخدم
                    </button>

                    <a href="{{ route('users.index') }}" class="btn btn-secondary px-4">
                        رجوع
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
