<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\CourseAssigner;
use Exception;

class StudentLevel extends Model
{
    protected $fillable = [
        'student_id',
        'level_id',
        'started_at',
        'ended_at'
    ];

    protected static function booted()
    {
        // Prevent multiple active levels
        static::creating(function ($record) {
            $exists = self::where('student_id', $record->student_id)
                ->whereNull('ended_at')
                ->exists();

            if ($exists) {
                throw new Exception('Student already has an active level.');
            }
        });

        // Assign courses AFTER level is created
        static::created(function ($studentLevel) {
            $student = $studentLevel->student;

            if ($student) {
                CourseAssigner::assign($student);
            }
        });
    }

    public function student() {
        return $this->belongsTo(Student::class);
    }

    public function level() {
        return $this->belongsTo(Level::class);
    }
}