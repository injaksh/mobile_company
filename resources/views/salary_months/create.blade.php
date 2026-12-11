@extends('layouts.app')

@section('title', 'إضافة راتب شهري')

@section('content')
<div class="container main-content">
    <div class="mb-4">
        <h2 class="fw-bold page-title">إضافة راتب شهري</h2>
        <p class="text-muted">شهر الرواتب المفتوح: {{ $openMonth->localized_month_name }}</p>
    </div>

    <div class="card custom-card">
        <div class="card-body p-4">
            @if ($employees->isEmpty())
                <div class="alert alert-info mb-0">تم إدخال رواتب كل الموظفين لهذا الشهر.</div>
            @else
                <form action="{{ route('salary_months.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">الموظف</label>
                        <select name="emp_id" class="form-select @error('emp_id') is-invalid @enderror" required>
                            <option value="">اختر الموظف</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" {{ old('emp_id') == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->employee_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('emp_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">الراتب</label>
                        <input type="number" name="salary_amount" class="form-control @error('salary_amount') is-invalid @enderror" value="{{ old('salary_amount') }}" min="0" step="0.01" required>
                        @error('salary_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary px-4">حفظ الراتب</button>
                    <a href="{{ route('salary_months.index') }}" class="btn btn-secondary px-4">رجوع</a>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
