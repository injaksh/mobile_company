@extends('layouts.app')

@section('title', 'تعديل راتب شهري')

@section('content')
<div class="container main-content">
    <div class="mb-4">
        <h2 class="fw-bold page-title">تعديل راتب {{ $empSalary->employee->employee_name }}</h2>
        <p class="text-muted">{{ $empSalary->salaryMonth->localized_month_name }}</p>
    </div>

    <div class="card custom-card">
        <div class="card-body p-4">
            <form action="{{ route('salary_months.update', $empSalary) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">الراتب</label>
                    <input type="number" name="salary_amount" class="form-control @error('salary_amount') is-invalid @enderror" value="{{ old('salary_amount', $empSalary->salary_amount) }}" min="0" step="0.01" required>
                    @error('salary_amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                <a href="{{ route('salary_months.index') }}" class="btn btn-secondary">رجوع</a>
            </form>
        </div>
    </div>
</div>
@endsection
