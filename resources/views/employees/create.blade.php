
@extends('layouts.app')

@section('title', 'إضافة موظف')

@section('content')

    <div class="mb-4">
        <h2 class="page-title">إضافة موظف جديد</h2>
        <p class="text-muted">إضافة بيانات الموظف وتحديد الفرع والقسم والوظيفة</p>
    </div>

    <div class="card custom-card">
        <div class="card-body">

            <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">اسم الموظف</label>

                    <input type="text"
                        name="employee_name"
                        class="form-control"
                        value="{{ old('employee_name') }}"
                        placeholder="اكتب اسم الموظف">

                    @error('employee_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">رقم الهاتف</label>

                    <input type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        placeholder="اكتب رقم الهاتف">

                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="employee@example.com">
                    @error('email')<div class="text-danger">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">الفرع</label>

                    <select name="branch_id" class="form-select">
                        <option value="">اختر الفرع</option>

                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('branch_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">القسم</label>

                    <select name="department_id" class="form-select">
                        <option value="">اختر القسم</option>

                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->department_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('department_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">الوظيفة</label>

                    <select name="job_id" class="form-select">
                        <option value="">اختر الوظيفة</option>

                        @foreach($jobs as $job)
                            <option value="{{ $job->id }}"
                                {{ old('job_id') == $job->id ? 'selected' : '' }}>
                                {{ $job->job_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('job_id')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">صورة الموظف</label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        class="form-control"
                        accept="image/*"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    حفظ الموظف
                </button>

                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    رجوع
                </a>

            </form>

        </div>
    </div>

@endsection
