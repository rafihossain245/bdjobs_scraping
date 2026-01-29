<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    protected $table = 'jobs_listings';

    protected $fillable = [
        'job_title',
        'job_description',
        'company_name',
        'location',
        'salary',
        'employment_type',
        'deadline',
        'requirements',
        'responsibilities',
        'experience',
        'education',
        'job_url',
        'job_category',
        'status',
        'posted_date',
    ];

    protected $casts = [
        'deadline' => 'date',
        'posted_date' => 'datetime',
    ];
}
