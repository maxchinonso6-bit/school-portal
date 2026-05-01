<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'matric_number',
        'user_id' 
    ];

    protected static function booted()
    {
        static::creating(function ($student) {

            if (!$student->matric_number) {
                do {
                    $matric = 'MAT' . mt_rand(10000, 99999);
                } while (self::where('matric_number', $matric)->exists());

                $student->matric_number = $matric;
            }

        });
    }

 

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Academic history per session (THIS is your core)
     */
    public function sessions()
    {
        return $this->hasMany(StudentSession::class);
    }

    /**
     * Results (should later be tied to assignments)
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Courses through enrollments
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }

    /**
     * Get current academic record
     */
    public function currentSession()
    {
        return $this->sessions()
            ->whereHas('session', function ($q) {
                $q->where('is_active', true);
            })
            ->first();
    }

    /**
     * Get current level
     */
    public function currentLevel()
    {
        return $this->currentSession()?->level;
    }
}