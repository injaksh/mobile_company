<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'employee_name',
        'phone',
        'email',
        'branch_id',
        'department_id',
        'job_id',
        'image',
    ];

    // الموظف يتبع فرع
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // الموظف يتبع قسم
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // الموظف يتبع وظيفة
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function empSalaries(): HasMany
    {
        return $this->hasMany(EmpSalary::class, 'emp_id');
    }
}
