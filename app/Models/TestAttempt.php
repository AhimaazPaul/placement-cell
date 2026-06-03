<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'mock_test_id',
        'score',
        'total_questions',
        'percentage',
        'is_completed',
        'started_at',
        'completed_at'
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // ================= USER =================
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ================= TEST =================
    public function test()
    {
        return $this->belongsTo(MockTest::class, 'mock_test_id');
    }

    // ================= ANSWERS =================
    public function answers()
    {
        return $this->hasMany(TestAnswer::class);
    }
}