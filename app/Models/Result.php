<?php

namespace App\Models;
use App\Services\GradeService;
use App\Models\Student;
use App\Models\Course;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'semester_id',
        'score',
    ];
    
    public function getGradeAttribute()
    {
        if (!is_numeric($this->score)) {
            return null;
        }

        return GradeService::getGrade((float) $this->score);
    }

    public function getGradePointAttribute()
    {
        $grade = $this->grade;

        if (!$grade) {
            return null;
        }

        return GradeService::getGradePoint($grade);
    }
    public function student()
    {
        return $this->belongsTo(\App\Models\Student::class, 'student_id', 'id');
    }

    public function course()
    {
        return $this->belongsTo(\App\Models\Course::class, 'course_id', 'id');
    }

    public function semester()
    {
        return $this->belongsTo(\App\Models\Semester::class, 'semester_id', 'id');
    }
}