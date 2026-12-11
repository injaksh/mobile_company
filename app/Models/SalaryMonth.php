<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryMonth extends Model
{
    protected $fillable = [
        'month_name',
        'opened',
    ];

    protected function casts(): array
    {
        return [
            'opened' => 'boolean',
        ];
    }

    public function getLocalizedMonthNameAttribute(): string
    {
        [$month, $year] = explode('-', strtolower($this->month_name));

        $monthNames = [
            'jan' => 'يناير',
            'feb' => 'فبراير',
            'mar' => 'مارس',
            'apr' => 'أبريل',
            'may' => 'مايو',
            'jun' => 'يونيو',
            'jul' => 'يوليو',
            'aug' => 'أغسطس',
            'sep' => 'سبتمبر',
            'oct' => 'أكتوبر',
            'nov' => 'نوفمبر',
            'dec' => 'ديسمبر',
        ];

        return ($monthNames[$month] ?? $month).'-'.$year;
    }

    public function empSalaries(): HasMany
    {
        return $this->hasMany(EmpSalary::class);
    }
}
