<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCertification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'issuer',
        'issue_date',
        'credential_id',
        'credential_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}