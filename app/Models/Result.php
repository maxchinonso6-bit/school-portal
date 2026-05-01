<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\CourseAssignment;
use App\Models\Semester;

class Result extends Model
{
    protected $fillable = [
        'student_id',
        'course_assignment_id',
        'ca_score',
        'exam_score',
        'total',
        'academic_session_id',
        'semester_id',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function assignment()
    {
        return $this->belongsTo(CourseAssignment::class, 'course_assignment_id');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function getCourseAttribute()
    {
        return $this->assignment?->course;
    }

    public function getTotalAttribute()
    {
        return ($this->ca_score ?? 0) + ($this->exam_score ?? 0);
    }

    public function getGradeAttribute()
    {
        $score = $this->total;

        return match (true) {
            $score >= 70 => 'A',
            $score >= 60 => 'B',
            $score >= 50 => 'C',
            $score >= 45 => 'D',
            $score >= 40 => 'E',
            default => 'F',
        };
    }

    public function getGradePointAttribute()
    {
        return match ($this->grade) {
            'A' => 5,
            'B' => 4,
            'C' => 3,
            'D' => 2,
            'E' => 1,
            default => 0,
        };
    }
}