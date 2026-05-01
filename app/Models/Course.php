<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'code',
        'units',
    ];

    /**
     * Enrollments tied to this course
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Results tied to this course
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Students through enrollments
     */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }
}