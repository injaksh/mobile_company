@extends('layouts.app')

@section('title', 'تعديل بيانات الفرع')

@section('content')
 
<div class="container main-content">

    <div class="mb-4">
        <h2 class="fw-bold">تعديل بيانات الفرع</h2>
        <p class="text-muted">يمكنك تعديل اسم الفرع أو عنوانه</p>
    </div>

    <div class="card custom-card">
        <div class="card-body p-4">

            <form action="{{ route('branches.update', $branch->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">اسم الفرع</label>

                    <input
                        type="text"
                        name="branch_name"
                        class="form-control @error('branch_name') is-invalid @enderror"
                        value="{{ old('branch_name', $branch->branch_name) }}"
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
                        value="{{ old('address', $branch->address) }}"
                    >

                    @error('address')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    حفظ التعديلات
                </button>

                <a href="{{ route('branches.index') }}"
                   class="btn btn-secondary px-4">
                    رجوع
                </a>

            </form>

        </div>
    </div>

</div>


@endsection
