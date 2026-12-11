@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
<div class="container main-content">

    <div class="mb-4">
        <h2 class="fw-bold page-title">الرئيسية</h2>
        <p class="text-muted">ملخص سريع لبيانات الشركة</p>
    </div>

    <div class="row g-3 mb-4">

        @foreach (
            [
                ['الموظفون', $summary['employees'], 'employees.index'],
                ['الفروع', $summary['branches'], 'branches.index'],
                ['الأقسام', $summary['departments'], 'departments.index'],
                ['الوظائف', $summary['jobs'], 'jobs.index']
            ] as [$label, $count, $routeName]
        )
            <div class="col-sm-6 col-xl-3">
                <div class="card custom-card h-100">

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route($routeName) }}" class="text-decoration-none text-reset">
                    @endif

                    <div class="text-muted">
                        {{ $label }}
                    </div>

                    <div class="fs-2 fw-bold">
                        {{ $count }}
                    </div>

                    @if (auth()->user()->role === 'admin')
                        </a>
                    @endif

                </div>
            </div>
        @endforeach

        @if (auth()->user()->role === 'admin')
            <div class="col-sm-6 col-xl-3">
                <a href="{{ route('users.index') }}" class="text-decoration-none text-reset">
                    <div class="card custom-card h-100">
                        <div class="text-muted">
                            المستخدمون
                        </div>

                        <div class="fs-2 fw-bold">
                            {{ $summary['users'] }}
                        </div>
                    </div>
                </a>
            </div>
        @endif

    </div>

    <div class="card custom-card mb-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <div>
                <h5 class="mb-1">الرواتب</h5>

                <p class="text-muted mb-0">
                    {{ $openMonth
                        ? 'الشهر المفتوح: ' .
                            $openMonth->localized_month_name .
                            ' · ' .
                            $openMonth->emp_salaries_count .
                            ' راتب مسجل'
                        : 'لا يوجد شهر رواتب مفتوح حاليًا' }}
                </p>
            </div>

            @if (auth()->user()->role === 'salaryEditor' && $openMonth)
                <a href="{{ route('salary_months.search') }}" class="btn btn-primary">
                    بحث وإضافة الرواتب
                </a>
            @else
                <a href="{{ route('salary_months.index') }}" class="btn btn-primary">
                    عرض جدول الرواتب
                </a>
            @endif

        </div>

    </div>

    <div class="card custom-card">

        <h5 class="mb-3">
            أحدث الرواتب المسجلة
        </h5>

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>الموظف</th>
                        <th>الوظيفة</th>
                        <th>الشهر</th>
                        <th>الراتب</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($recentSalaries as $salary)
                        <tr>

                            <td>
                                {{ $salary->employee?->employee_name }}
                            </td>

                            <td>
                                {{ $salary->employee?->job?->job_name ?? '—' }}
                            </td>

                            <td>
                                {{ $salary->salaryMonth->localized_month_name }}
                            </td>

                            <td>
                                {{ number_format($salary->salary_amount, 2) }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                لا توجد رواتب مسجلة حتى الآن
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection
