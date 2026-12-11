
@extends('layouts.app')

@section('title', 'تعديل بيانات المستخدم')

@section('content')

<div class="container main-content">

    <div class="mb-4">
        <h2 class="fw-bold">تعديل بيانات المستخدم</h2>
        <p class="text-muted">
            يمكنك تعديل بيانات المستخدم وتحديد صلاحياته
        </p>
    </div>

    <div class="card custom-card">
        <div class="card-body p-4">

            <form action="{{ route('users.update', $user->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">اسم المستخدم</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $user->name) }}"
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
                        value="{{ old('email', $user->email) }}"
                    >

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">نوع المستخدم</label>

                    <select
                        name="role"
                        class="form-select @error('role') is-invalid @enderror"
                    >
                        <option value="none" {{ old('role', $user->role) == 'none' ? 'selected' : '' }}>
                            بدون صلاحيات
                        </option>

                        <option value="salaryEditor" {{ old('role', $user->role) == 'salaryEditor' ? 'selected' : '' }}>
                            مسؤول الرواتب
                        </option>

                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                            مدير النظام
                        </option>
                    </select>

                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch mb-4">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">الحساب مفعل ويمكنه استخدام الموقع</label>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary px-4">
                        حفظ التعديلات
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
