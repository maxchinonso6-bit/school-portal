<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


    class StudentSession extends Model
{
    protected $fillable = [
        'student_id',
        'academic_session_id',
        'level_id',
        'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function session()
    {
        return $this->belongsTo(AcademicSession::class, 'academic_session_id');
    }

    public function level()
    {
        return $this->belongsTo(Level::class);
    }
}
