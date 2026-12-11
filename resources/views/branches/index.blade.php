
@extends('layouts.app')

@section('title', 'إدارة الأقسام')

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="page-title">إدارة الفروع</h2>

            <p class="text-muted mb-0">
                إدارة فروع شركة الموبايلات
            </p>
        </div>

        <a href="{{ route('branches.create') }}" class="btn btn-primary">
            + إضافة فرع
        </a>

    </div>

    <div class="card custom-card">
        <div class="card-body">

            <h5 class="mb-3">الفروع المسجلة</h5>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم الفرع</th>
                            <th>العنوان</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($branches as $branch)

                            <tr>
                                <td>{{ $branch->id }}</td>

                                <td>{{ $branch->branch_name }}</td>

                                <td>{{ $branch->address }}</td>

                                <td>

                                    <a href="{{ route('branches.edit', $branch->id) }}"
                                        class="btn btn-sm btn-warning">
                                        تعديل
                                    </a>

                                    <form action="{{ route('branches.destroy', $branch->id) }}"
                                        method="POST" class="d-inline"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا الفرع؟')">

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
                                    لا توجد فروع مسجلة حتى الآن
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

@endsection
