@extends('layouts.app')

@section('title', 'الرواتب الشهرية')

@section('content')
<div class="container main-content">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold page-title">الرواتب الشهرية</h2>
            <p class="text-muted mb-0">رواتب الموظفين حسب الشهر</p>
        </div>

        @if (auth()->user()->role === 'salaryEditor' && $openMonth)
            <a href="{{ route('salary_months.search') }}" class="btn btn-primary">بحث وإضافة الرواتب</a>
        @endif
    </div>

    @if (auth()->user()->role === 'admin')
        <div class="card custom-card mb-4">
            <div class="card-body">
                <h5>فتح شهر للإيديتور</h5>
                <form action="{{ route('salary_months.open') }}" method="POST" class="row g-2 align-items-end">
                    @csrf
                    <div class="col-md-6">
                        <label class="form-label">الشهر</label>
                        <select name="month" class="form-select @error('month') is-invalid @enderror" required>
                            <option value="">اختر الشهر</option>
                            @foreach ([1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'] as $monthNumber => $monthName)
                                <option value="{{ $monthNumber }}" {{ old('month', now()->month) == $monthNumber ? 'selected' : '' }}>{{ $monthName }}</option>
                            @endforeach
                        </select>
                        @error('month')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">السنة</label>
                        <input type="number" name="year" class="form-control @error('year') is-invalid @enderror" value="{{ old('year', now()->year) }}" min="2000" max="2100" required>
                        @error('year')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12"><button type="submit" class="btn btn-primary">فتح الشهر</button></div>
                </form>
                @if ($openMonth)
                    <p class="mt-3 mb-0">الشهر المفتوح حاليًا: {{ $openMonth->localized_month_name }}</p>
                @else
                    <p class="mt-3 mb-0">لا يوجد شهر مفتوح حاليًا</p>
                @endif
            </div>
        </div>
    @elseif ($openMonth)
        <div class="alert alert-info">الشهر المفتوح لإضافة الرواتب: {{ $openMonth->localized_month_name }}</div>
    @endif

    <div class="card custom-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('salary_months.index') }}" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label for="month_id" class="form-label">عرض رواتب الشهر</label>
                    <select id="month_id" name="month_id" class="form-select" required>
                        @foreach ($salaryMonths as $salaryMonth)
                            <option value="{{ $salaryMonth->id }}" @selected((int) $selectedMonthId === $salaryMonth->id)>{{ $salaryMonth->localized_month_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-auto"><button type="submit" class="btn btn-primary">عرض</button></div>
            </form>
            @if (auth()->user()->role === 'admin' && $selectedMonthId)
                <div class="d-flex gap-2 mt-3">
                    <a class="btn btn-outline-success" href="{{ route('salary_months.export', ['month_id' => $selectedMonthId]) }}">تصدير Excel (CSV)</a>
                    <div>
                        <form action="{{ route('salary_months.email') }}" method="POST">
                            @csrf
                            <input type="hidden" name="month_id" value="{{ $selectedMonthId }}">
                            <button type="submit" class="btn btn-outline-primary" onclick="return confirm('إضافة رسائل رواتب هذا الشهر إلى قائمة الإرسال؟')">إرسال الرواتب بالبريد</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="card custom-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الموظف</th>
                            <th>الوظيفة</th>
                            <th>الشهر</th>
                            <th>الراتب</th>
                            @if (auth()->user()->role === 'salaryEditor')<th>الإجراءات</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($empSalaries as $empSalary)
                            <tr>
                                <td>{{ $empSalary->id }}</td>
                                <td>{{ $empSalary->employee->employee_name }}</td>
                                <td>{{ $empSalary->employee->job?->job_name ?? '—' }}</td>
                                <td>{{ $empSalary->salaryMonth->localized_month_name }}</td>
                                <td>
                                    @if (auth()->user()->role === 'salaryEditor' && $empSalary->salaryMonth->opened)
                                        <a href="{{ route('salary_months.edit', $empSalary) }}" class="text-decoration-none">{{ number_format($empSalary->salary_amount, 2) }}</a>
                                    @else
                                        {{ number_format($empSalary->salary_amount, 2) }}
                                    @endif
                                </td>
                                @if (auth()->user()->role === 'salaryEditor')
                                    <td>@if ($empSalary->salaryMonth->opened)<form action="{{ route('salary_months.destroy', $empSalary) }}" method="POST" onsubmit="return confirm('هل تريد حذف هذا الراتب؟')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger" type="submit">حذف</button></form>@else — @endif</td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->role === 'salaryEditor' ? 6 : 5 }}" class="text-center text-muted py-4">لا توجد رواتب مسجلة حتى الآن</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
