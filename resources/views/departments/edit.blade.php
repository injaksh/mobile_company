
@extends('layouts.app')

@section('title', 'تعديل القسم')

@section('content')

    <div class="mb-4">
        <h2 class="page-title">تعديل القسم</h2>
        <p class="text-muted">تعديل بيانات القسم</p>
    </div>

    <div class="card custom-card">
        <div class="card-body">

            <form action="{{ route('departments.update', $department->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">اسم القسم</label>

                    <input
                        type="text"
                        name="department_name"
                        class="form-control"
                        value="{{ old('department_name', $department->department_name) }}"
                    >

                    @error('department_name')
                        <div class="text-danger mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="btn btn-primary">
                    حفظ التعديلات
                </button>

                <a href="{{ route('departments.index') }}"
                   class="btn btn-secondary">
                    رجوع
                </a>

            </form>

        </div>
    </div>

@endsection
