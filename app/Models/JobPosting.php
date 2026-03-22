<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPosting extends Model
{
    protected $table = 'job_postings';

    protected $fillable = [
        'title',
        'description',
        'is_active'
    ];

    public function applications()
    {
        return $this->hasMany(Application::class, 'job_id');
    }
}