<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\SalaryMonthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin,salaryEditor'])
    ->name('dashboard');

// Authentication Routes

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin Routes

Route::middleware(['auth', 'role:admin'])->group(function () {

    // Branches Routes

    Route::get('/branches', [BranchController::class, 'index'])
        ->name('branches.index');

    Route::get('/branches/create', [BranchController::class, 'create'])
        ->name('branches.create');

    Route::post('/branches', [BranchController::class, 'store'])
        ->name('branches.store');

    Route::get('/branches/{id}/edit', [BranchController::class, 'edit'])
        ->name('branches.edit');

    Route::put('/branches/{id}', [BranchController::class, 'update'])
        ->name('branches.update');

    Route::delete('/branches/{id}', [BranchController::class, 'destroy'])
        ->name('branches.destroy');

    // Departments Routes

    Route::get('/departments', [DepartmentController::class, 'index'])
        ->name('departments.index');

    Route::get('/departments/create', [DepartmentController::class, 'create'])
        ->name('departments.create');

    Route::post('/departments', [DepartmentController::class, 'store'])
        ->name('departments.store');

    Route::get('/departments/{id}/edit', [DepartmentController::class, 'edit'])
        ->name('departments.edit');

    Route::put('/departments/{id}', [DepartmentController::class, 'update'])
        ->name('departments.update');

    Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])
        ->name('departments.destroy');

    // Jobs Routes

    Route::get('/jobs', [JobController::class, 'index'])
        ->name('jobs.index');

    Route::get('/jobs/create', [JobController::class, 'create'])
        ->name('jobs.create');

    Route::post('/jobs', [JobController::class, 'store'])
        ->name('jobs.store');

    Route::get('/jobs/{id}/edit', [JobController::class, 'edit'])
        ->name('jobs.edit');

    Route::put('/jobs/{id}', [JobController::class, 'update'])
        ->name('jobs.update');

    Route::delete('/jobs/{id}', [JobController::class, 'destroy'])
        ->name('jobs.destroy');

    // Employees Routes

    Route::get('/employees', [EmployeeController::class, 'index'])
        ->name('employees.index');

    Route::get('/employees/create', [EmployeeController::class, 'create'])
        ->name('employees.create');

    Route::post('/employees', [EmployeeController::class, 'store'])
        ->name('employees.store');

    Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])
        ->name('employees.edit');

    Route::put('/employees/{id}', [EmployeeController::class, 'update'])
        ->name('employees.update');

    Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
        ->name('employees.destroy');

    // Users Routes

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');
    // تعديل المستخدمين
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->name('users.edit');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');
    Route::patch('/users/{user}/active', [UserController::class, 'toggleActive'])
        ->name('users.toggle_active');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');

});

Route::middleware(['auth', 'role:admin,salaryEditor'])->group(function () {

    // عرض الرواتب الشهرية
    Route::get('/salary-month', [SalaryMonthController::class, 'index'])
        ->name('salary_months.index');

});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/salary-month/export', [SalaryMonthController::class, 'export'])->name('salary_months.export');
    Route::post('/salary-month/email', [SalaryMonthController::class, 'emailMonth'])->name('salary_months.email');
});

Route::middleware(['auth', 'role:salaryEditor'])->group(function () {
    Route::get('/salary-month/search', [SalaryMonthController::class, 'search'])->name('salary_months.search');
    Route::post('/salary-month/bulk-update', [SalaryMonthController::class, 'bulkUpdate'])->name('salary_months.bulk_update');
    Route::get('/salary-month/create', [SalaryMonthController::class, 'create'])
        ->name('salary_months.create');
    Route::post('/salary-month', [SalaryMonthController::class, 'store'])
        ->name('salary_months.store');
    Route::get('/salary-month/{empSalary}/edit', [SalaryMonthController::class, 'edit'])
        ->name('salary_months.edit');
    Route::put('/salary-month/{empSalary}', [SalaryMonthController::class, 'update'])
        ->name('salary_months.update');
    Route::delete('/salary-month/{empSalary}', [SalaryMonthController::class, 'destroy'])
        ->name('salary_months.destroy');
});

Route::post('/salary-month/open', [SalaryMonthController::class, 'openMonth'])
    ->middleware(['auth', 'role:admin'])
    ->name('salary_months.open');
