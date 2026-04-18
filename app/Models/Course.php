<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'code',
        'units',
        'level_id'
    ];

    /**
     * Link to the level this course belongs to
     */
    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    /**
     * Link to the semester this course belongs to
     */
    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    /**
     * Link to all enrollments for this course
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }

    /**
     * Optional: prevent duplicate courses in the same level and semester
     * Can be enforced at database level or in code when creating courses
     */
    public static function booted()
    {
        static::creating(function ($course) {
            $exists = self::where('code', $course->code)
                          ->where('level_id', $course->level_id)
                          ->exists();
            if ($exists) {
                throw new \Exception('Course with this code already exists for this level and semester.');
            }
        });
    }
}