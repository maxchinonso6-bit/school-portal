<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\Result;
class Student extends Model
{
    protected $fillable = [
        'user_id',
        'matric_number'
    ];

    /**
     * Booted method
     * Handles ONLY student-related concerns (not course assignment)
     */
    protected static function booted()
    {
        // Auto-generate matric number if not provided
        static::creating(function ($student) {
            if (!$student->matric_number) {
                $student->matric_number = 'MAT' . rand(1000, 9999);
            }
        });
    }

    /**
     * Relationships
     */

    // Link to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Student has many level records (history)
    public function studentLevels()
    {
        return $this->hasMany(StudentLevel::class);
    }
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function currentLevel()
    {
        return $this->studentLevels()
            ->whereNull('ended_at')
            ->first()?->level;
    }

    // Courses through enrollments
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }
}