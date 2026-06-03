<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'mock_test_id',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_option',
        'skill_tag'
    ];

    // Question belongs to a test
    public function test()
    {
        return $this->belongsTo(MockTest::class, 'mock_test_id');
    }
}