
@extends('layouts.app')

@section('title', 'إدارة الموظفين')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="page-title">إدارة الموظفين</h2>
            <p class="text-muted">إدارة موظفي شركة الموبايلات</p>
        </div>

        <a href="{{ route('employees.create') }}" class="btn btn-primary">
            + إضافة موظف
        </a>

    </div>

    <div class="card custom-card">
        <div class="card-body">

            <h5 class="mb-3">الموظفين المسجلين</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم الموظف</th>
                            <th>رقم الهاتف</th>
                            <th>البريد الإلكتروني</th>
                            <th>الفرع</th>
                            <th>القسم</th>
                            <th>الوظيفة</th>
                            <th>الصورة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($employees as $employee)

                            <tr>
                                <td>{{ $employee->id }}</td>

                                <td>{{ $employee->employee_name }}</td>

                                <td>{{ $employee->phone }}</td>
                                <td>{{ $employee->email ?: 'غير مسجل' }}</td>


                                <td>{{ $employee->branch->branch_name }}</td>

                                <td>{{ $employee->department->department_name }}</td>

                                <td>{{ $employee->job->job_name }}</td>
                                <td>
                                    @if($employee->image)
                                        <img src="{{ Storage::url($employee->image) }}" alt="Profile Image" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                                    @endif
                                </td>
                                <td>

                                    <a href="{{ route('employees.edit', $employee->id) }}"
                                    class="btn btn-sm btn-warning">
                                        تعديل
                                    </a>

                                    <form action="{{ route('employees.destroy', $employee->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('هل أنت متأكد من حذف الموظف؟')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            حذف
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    لا يوجد موظفين مسجلين حتى الآن
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

@endsection
