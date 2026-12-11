
@extends('layouts.app')

@section('title', 'إضافة قسم جديد')

@section('content')

    <div class="mb-4">
        <h2 class="page-title">إضافة قسم جديد</h2>
        <p class="text-muted">إضافة قسم جديد للشركة</p>
    </div>

    <div class="card custom-card">
        <div class="card-body">

            <form action="{{ route('departments.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">اسم القسم</label>

                    <input
                        type="text"
                        name="department_name"
                        class="form-control"
                        placeholder="اكتب اسم القسم"
                        value="{{ old('department_name') }}"
                    >

                    @error('department_name')
                        <div class="text-danger mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="btn btn-primary">
                    حفظ القسم
                </button>

                <a href="{{ route('departments.index') }}"
                    class="btn btn-secondary">
                    رجوع
                </a>

            </form>

        </div>
    </div>

@endsection
