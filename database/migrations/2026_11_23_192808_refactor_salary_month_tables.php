<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::rename('salary_months', 'old_salary_months');

        Schema::create('salary_months', function (Blueprint $table) {
            $table->id();
            $table->string('month_name')->unique();
            $table->boolean('opened')->default(false);
            $table->timestamps();
        });

        Schema::create('emp_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emp_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('salary_month_id')->constrained('salary_months')->cascadeOnDelete();
            $table->decimal('salary_amount', 10, 2);
            $table->timestamps();
            $table->unique(['emp_id', 'salary_month_id']);
        });

        $now = now();
        $monthNames = [
            1 => 'jan', 2 => 'feb', 3 => 'mar', 4 => 'apr',
            5 => 'may', 6 => 'jun', 7 => 'jul', 8 => 'aug',
            9 => 'sep', 10 => 'oct', 11 => 'nov', 12 => 'dec',
        ];

        foreach (DB::table('salary_periods')->get() as $period) {
            $monthName = $monthNames[$period->month].'-'.$period->year;
            DB::table('salary_months')->insert([
                'month_name' => $monthName,
                'opened' => $period->is_open,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach (DB::table('old_salary_months')->get() as $salary) {
            $monthName = $monthNames[$salary->month].'-'.$salary->year;
            DB::table('salary_months')->insertOrIgnore([
                'month_name' => $monthName,
                'opened' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $salaryMonthId = DB::table('salary_months')->where('month_name', $monthName)->value('id');
            DB::table('emp_salaries')->insert([
                'emp_id' => $salary->employee_id,
                'salary_month_id' => $salaryMonthId,
                'salary_amount' => $salary->basic_salary,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        Schema::dropIfExists('old_salary_months');
        Schema::dropIfExists('salary_periods');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $months = DB::table('salary_months')->get();
        $salaries = DB::table('emp_salaries')->get();

        Schema::dropIfExists('emp_salaries');
        Schema::dropIfExists('salary_months');

        Schema::create('salary_periods', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->boolean('is_open')->default(false);
            $table->timestamps();
            $table->unique(['month', 'year']);
        });

        Schema::create('salary_months', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->unsignedTinyInteger('month');
            $table->unsignedSmallInteger('year');
            $table->decimal('basic_salary', 10, 2);
            $table->decimal('bonus', 10, 2)->default(0);
            $table->decimal('deduction', 10, 2)->default(0);
            $table->decimal('net_salary', 10, 2);
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->unique(['employee_id', 'month', 'year']);
        });

        $monthNumbers = [
            'jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4,
            'may' => 5, 'jun' => 6, 'jul' => 7, 'aug' => 8,
            'sep' => 9, 'oct' => 10, 'nov' => 11, 'dec' => 12,
        ];
        $now = now();
        $salaryMonthIds = [];

        foreach ($months as $salaryMonth) {
            [$monthName, $year] = explode('-', $salaryMonth->month_name);
            $month = $monthNumbers[$monthName];
            DB::table('salary_periods')->insert([
                'month' => $month,
                'year' => $year,
                'is_open' => $salaryMonth->opened,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $salaryMonthIds[$salaryMonth->id] = [$month, $year];
        }

        foreach ($salaries as $salary) {
            [$month, $year] = $salaryMonthIds[$salary->salary_month_id];
            DB::table('salary_months')->insert([
                'employee_id' => $salary->emp_id,
                'month' => $month,
                'year' => $year,
                'basic_salary' => $salary->salary_amount,
                'bonus' => 0,
                'deduction' => 0,
                'net_salary' => $salary->salary_amount,
                'status' => 'unpaid',
                'paid_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
};
