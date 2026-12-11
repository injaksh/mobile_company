<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_months', function (Blueprint $table) {

            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('month');

            $table->unsignedSmallInteger('year');

            $table->decimal('basic_salary', 10, 2);

            $table->decimal('bonus', 10, 2)->default(0);

            $table->decimal('deduction', 10, 2)->default(0);

            $table->decimal('net_salary', 10, 2);

            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');

            $table->timestamps();

            $table->unique(['employee_id', 'month', 'year']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_months');
    }
};
