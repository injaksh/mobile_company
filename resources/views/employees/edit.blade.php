
@extends('layouts.app')

@section('title', 'تعديل الموظف')

@section('content')

    <div class="mb-4">
        <h2 class="page-title">تعديل بيانات الموظف</h2>
        <p class="text-muted">تحديث بيانات الموظف</p>
    </div>

    <div class="card custom-card">
        <div class="card-body">

            <form action="{{ route('employees.update', $employee->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">اسم الموظف</label>

                    <input type="text"
                        name="employee_name"
                        class="form-control"
                        value="{{ old('employee_name', $employee->employee_name) }}">

                    @error('employee_name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">رقم الهاتف</label>

                    <input type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone', $employee->phone) }}">

                    @error('phone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}">
                    @error('email')<div class="text-danger">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">الفرع</label>

                    <select name="branch_id" class="form-select">
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                {{ old('branch_id', $employee->branch_id) == $branch->id ? 'selected' : '' }}>
                                {{ $branch->branch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">القسم</label>

                    <select name="department_id" class="form-select">
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->department_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">الوظيفة</label>

                    <select name="job_id" class="form-select">
                        @foreach($jobs as $job)
                            <option value="{{ $job->id }}"
                                {{ old('job_id', $employee->job_id) == $job->id ? 'selected' : '' }}>
                                {{ $job->job_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">الصورة</label>

                    <input type="file"
                        name="image"
                        class="form-control"
                        accept="image/*">

                    @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    @if($employee->image)
                        <img src="{{ Storage::url($employee->image) }}" alt="Profile Image" class="img-thumbnail mt-2" style="max-width: 100px; max-height: 100px;">
                    @endif
                </div>
                <button type="submit" class="btn btn-primary">
                    حفظ التعديلات
                </button>

                <a href="{{ route('employees.index') }}"
                   class="btn btn-secondary">
                    رجوع
                </a>

            </form>

        </div>
    </div>

@endsection
