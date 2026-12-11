
@extends('layouts.app')

@section('title', 'إدارة الوظائف')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="page-title">إدارة الوظائف</h2>
            <p class="text-muted">إدارة وظائف الشركة والأقسام التابعة لها</p>
        </div>

        <a href="{{ route('jobs.create') }}" class="btn btn-primary">
            + إضافة وظيفة
        </a>

    </div>

    <div class="card custom-card">
        <div class="card-body">

            <h5 class="mb-3">الوظائف المسجلة</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم الوظيفة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($jobs as $job)

                            <tr>
                                <td>{{ $job->id }}</td>

                                <td>{{ $job->job_name }}</td>


                                <td>

                                    <a href="{{ route('jobs.edit', $job->id) }}"
                                    class="btn btn-sm btn-warning">
                                        تعديل
                                    </a>

                                    <form action="{{ route('jobs.destroy', $job->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('هل أنت متأكد من حذف الوظيفة؟')">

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
                                <td colspan="4" class="text-center text-muted py-4">
                                    لا توجد وظائف مسجلة حتى الآن
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

@endsection
