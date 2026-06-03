<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillAnalytics extends Model
{
    protected $fillable = [
        'user_id',
        'aptitude_score',
        'verbal_score',
        'logical_score',
        'technical_score',
        'total_tests',
        'overall_percentage'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}