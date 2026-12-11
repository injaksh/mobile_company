
@extends('layouts.app')

@section('title', 'تعديل الوظيفة')

@section('content')

    <div class="mb-4">
        <h2 class="page-title">تعديل الوظيفة</h2>
        <p class="text-muted">تعديل بيانات الوظيفة</p>
    </div>

    <div class="card custom-card">
        <div class="card-body">

            <form action="{{ route('jobs.update', $job->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">اسم الوظيفة</label>

                    <input
                        type="text"
                        name="job_name"
                        class="form-control"
                        value="{{ old('job_name', $job->job_name) }}"
                    >

                    @error('job_name')
                        <div class="text-danger mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <button type="submit" class="btn btn-primary">
                    حفظ التعديلات
                </button>

                <a href="{{ route('jobs.index') }}"
                   class="btn btn-secondary">
                    رجوع
                </a>

            </form>

        </div>
    </div>

@endsection
