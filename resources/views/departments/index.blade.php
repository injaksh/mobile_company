
@extends('layouts.app')

@section('title', 'إدارة الأقسام')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <div class="container">
        <div class="main-card">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h3>إدارة الأقسام</h3>

                <a href="{{ route('departments.create') }}" class="btn btn-primary">
                    إضافة قسم جديد
                </a>

            </div>

            <table class="table table-bordered table-hover text-center">

                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>اسم القسم</th>
                        <th>الإجراءات</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($departments as $department)

                        <tr>
                            <td>{{ $department->id }}</td>
                            <td>{{ $department->department_name }}</td>
                            <td>

                                <a href="{{ route('departments.edit', $department->id) }}"
                                class="btn btn-sm btn-warning">
                                    تعديل
                                </a>

                                <form action="{{ route('departments.destroy', $department->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟')">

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
                            <td colspan="2">لا توجد أقسام حتى الآن</td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
