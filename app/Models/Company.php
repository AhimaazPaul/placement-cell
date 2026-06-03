<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'website',
    ];

    // COMPANY HAS MANY JOBS
    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class);
    }
}