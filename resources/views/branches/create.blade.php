@extends('layouts.app')

@section('title', 'إضافة فرع جديد')

@section('content')

<div class="container main-content">

    <div class="mb-4">
        <h2 class="fw-bold">إضافة فرع جديد</h2>
        <p class="text-muted">أدخل بيانات الفرع الجديد</p>
    </div>

    <div class="card custom-card">
        <div class="card-body p-4">

            <form action="{{ route('branches.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">اسم الفرع</label>

                    <input
                        type="text"
                        name="branch_name"
                        class="form-control @error('branch_name') is-invalid @enderror"
                        placeholder="مثال: الفرع الرئيسي"
                        value="{{ old('branch_name') }}"
                    >

                    @error('branch_name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">عنوان الفرع</label>

                    <input
                        type="text"
                        name="address"
                        class="form-control @error('address') is-invalid @enderror"
                        placeholder="مثال: القاهرة - مدينة نصر"
                        value="{{ old('address') }}"
                    >

                    @error('address')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary px-4">
                        حفظ الفرع
                    </button>

                    <a href="{{ route('branches.index') }}"
                       class="btn btn-secondary px-4">
                        رجوع
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
