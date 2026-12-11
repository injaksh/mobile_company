<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'company_jobs';

    protected $fillable = [
        'job_name',
    ];
}
