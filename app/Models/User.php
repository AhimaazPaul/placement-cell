<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [

        'name',
        'email',
        'password',
        'role',

        'phone',
        'dob',
        'address',

        'college',
        'department',
        'year',
        'cgpa',

        'skills',
        'soft_skills',

        'github',
        'linkedin',
        'portfolio',

        'resume',
        'profile_photo',

        /*
        |--------------------------------------------------------------------------
        | RESUME BUILDER
        |--------------------------------------------------------------------------
        */

        'career_objective',
        'projects',
        'achievements',
        'languages',
        'hobbies',

        /*
        |--------------------------------------------------------------------------
        | NEW RESUME FEATURES
        |--------------------------------------------------------------------------
        */

        'resume_template',
        'resume_last_saved_at',
        'resume_template_id',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [

        'password',
        'remember_token',

    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [

            'email_verified_at' => 'datetime',

            'password' => 'hashed',

            'resume_last_saved_at' => 'datetime',

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    public function savedJobs()
    {
        return $this->belongsToMany(JobPosting::class, 'saved_jobs');
    }

    public function skillAnalytics()
    {
        return $this->hasOne(SkillAnalytics::class);
    }

    public function resumeTemplate()
    {
        return $this->belongsTo(ResumeTemplate::class);
    }

    /*
    |--------------------------------------------------------------------------
    | EDUCATIONS
    |--------------------------------------------------------------------------
    */

    public function educations()
    {
        return $this->hasMany(Education::class)
            ->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | EXPERIENCES
    |--------------------------------------------------------------------------
    */

    public function experiences()
    {
        return $this->hasMany(Experience::class)
            ->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | SKILLS
    |--------------------------------------------------------------------------
    */

    public function studentSkills()
    {
        return $this->hasMany(StudentSkill::class)
            ->latest();
    }

    /*
    |--------------------------------------------------------------------------
    | CERTIFICATES
    |--------------------------------------------------------------------------
    */

    public function certificates()
    {
        return $this->hasMany(Certificate::class)
            ->latest();
    }
}