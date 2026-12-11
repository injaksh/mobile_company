
@extends('layouts.app')

@section('title', 'إضافة وظيفة')

@section('content')

    <div class="mb-4">
        <h2 class="page-title">إضافة وظيفة جديدة</h2>
        <p class="text-muted">إضافة وظيفة جديدة للشركة</p>
    </div>

    <div class="card custom-card">
        <div class="card-body">

            <form action="{{ route('jobs.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">اسم الوظيفة</label>

                    <input
                        type="text"
                        name="job_name"
                        class="form-control"
                        placeholder="مثال: مدير مبيعات"
                        value="{{ old('job_name') }}"
                    >

                    @error('job_name')
                        <div class="text-danger mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="btn btn-primary">
                    حفظ الوظيفة
                </button>

                <a href="{{ route('jobs.index') }}" class="btn btn-secondary">
                    رجوع
                </a>

            </form>

        </div>
    </div>

@endsection
