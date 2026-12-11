
@extends('layouts.app')

@section('title', 'إدارة المستخدمين')

@section('content')

<div class="container main-content">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold page-title">إدارة المستخدمين</h2>
            <p class="text-muted mb-0">
                عرض وإدارة حسابات المستخدمين وصلاحياتهم
            </p>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + إضافة مستخدم
        </a>
    </div>

    <div class="card custom-card">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المستخدم</th>
                            <th>البريد الإلكتروني</th>
                            <th>نوع المستخدم</th>
                            <th>حالة الحساب</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($users as $user)

                            <tr>
                                <td>{{ $user->id }}</td>

                                <td>{{ $user->name }}</td>

                                <td>{{ $user->email }}</td>

                                <td>
                                    @if ($user->role == 'admin')
                                        <span class="badge bg-danger">
                                            مدير النظام
                                        </span>
                                    @elseif ($user->role == 'salaryEditor')
                                        <span class="badge bg-success">
                                            مسؤول الرواتب
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            بدون صلاحيات
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $user->is_active ? 'مفعل' : 'معطل' }}</span>
                                </td>

                                <td>
                                    {{ $user->created_at->format('Y-m-d') }}
                                </td>
                                <td>
                                    <a href="{{ route('users.edit', $user->id) }}"
                                    class="btn btn-sm btn-warning">
                                        تعديل
                                    </a>
                                    
                                    @if (auth()->id() !== $user->id)
                                        <form action="{{ route('users.toggle_active', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-secondary' : 'btn-success' }}">{{ $user->is_active ? 'تعطيل' : 'تفعيل' }}</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('users.destroy', $user->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">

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
                                <td colspan="7" class="text-center text-muted py-4">
                                    لا يوجد مستخدمون حتى الآن
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
