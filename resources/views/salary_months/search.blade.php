@extends('layouts.app')

@section('title', 'البحث عن رواتب')

@section('content')
<div class="container main-content">

    <div class="mb-4">
        <h2 class="fw-bold page-title">البحث عن الموظفين والرواتب</h2>
        <p class="text-muted">
            الشهر المفتوح: {{ $openMonth->localized_month_name }}
        </p>
    </div>

    <div class="card custom-card mb-4">
        <form action="{{ route('salary_months.search') }}" method="GET" class="row g-3 align-items-end">

            <input type="hidden" name="searched" value="1">

            <div class="col-md-6 col-xl-3">
                <label class="form-label">الفرع</label>
                <select name="branch_id" class="form-select">
                    <option value="">كل الفروع</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id }}"
                            @selected(request('branch_id') == $branch->id)>
                            {{ $branch->branch_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 col-xl-3">
                <label class="form-label">القسم</label>
                <select name="department_id" class="form-select">
                    <option value="">كل الأقسام</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}"
                            @selected(request('department_id') == $department->id)>
                            {{ $department->department_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 col-xl-3">
                <label class="form-label">الوظيفة</label>
                <select name="job_id" class="form-select">
                    <option value="">كل الوظائف</option>
                    @foreach ($jobs as $job)
                        <option value="{{ $job->id }}"
                            @selected(request('job_id') == $job->id)>
                            {{ $job->job_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 col-xl-3">
                <label class="form-label">اسم الموظف</label>
                <input
                    type="search"
                    name="name"
                    class="form-control"
                    value="{{ request('name') }}"
                    placeholder="اكتب اسم الموظف">
            </div>

            <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        value="1"
                        id="without_salary"
                        name="without_salary"
                        @checked(request()->boolean('without_salary'))>

                    <label class="form-check-label" for="without_salary">
                        عرض الموظفين الذين لم يسجل لهم راتب
                    </label>
                </div>

                <button class="btn btn-primary px-4" type="submit">
                    بحث
                </button>
            </div>

        </form>
    </div>

    @if ($employees !== null)

        <div class="card custom-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                    نتائج البحث ({{ $employees->count() }})
                </h5>

                <span class="text-muted">
                    أدخل الرواتب ثم احفظ
                </span>
            </div>

            @if ($employees->isNotEmpty())

                <form action="{{ route('salary_months.bulk_update') }}" method="POST">
                    @csrf

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>اسم الموظف</th>
                                    <th>الوظيفة</th>
                                    <th>الراتب</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($employees as $index => $employee)
                                    <tr>

                                        <td>
                                            {{ $employee->employee_name }}
                                        </td>

                                        <td>
                                            {{ $employee->job?->job_name ?? '—' }}
                                        </td>

                                        <td>

                                            <input
                                                type="hidden"
                                                name="salaries[{{ $index }}][employee_id]"
                                                value="{{ $employee->id }}">

                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                class="form-control"
                                                name="salaries[{{ $index }}][salary_amount]"
                                                value="{{ old("salaries.$index.salary_amount", $employee->empSalaries->first()?->salary_amount) }}"
                                                placeholder="أدخل الراتب">

                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        حفظ الرواتب
                    </button>

                </form>

            @else

                <div class="text-center text-muted py-4">
                    لا توجد نتائج مطابقة للبحث
                </div>

            @endif

        </div>

    @endif

</div>
@endsection
