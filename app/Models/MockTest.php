<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MockTest extends Model
{
    protected $fillable = [
        'title',
        'description',
        'time_limit'
    ];

    // One test has many questions
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // One test has many attempts (students taking it)
    public function attempts()
    {
        return $this->hasMany(TestAttempt::class);
    }
}