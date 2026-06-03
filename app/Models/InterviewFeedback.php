<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterviewFeedback extends Model
{
    protected $table = 'interview_feedback';

    protected $fillable = [

        'interview_id',
        'user_id',
        'technical_feedback',
        'communication_feedback',
        'overall_feedback',
        'rating',
        'result'

    ];

    public function interview()
    {
        return $this->belongsTo(Interview::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}