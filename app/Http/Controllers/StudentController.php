<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\CgpaService;

class StudentController extends Controller
{
    public function cgpa($studentId)
    {
        $student = \App\Models\Student::findOrFail($studentId);

        return response()->json([
            'student' => $student->matric_number,
            'cgpa' => CgpaService::forStudent($student),
        ]);
    }
}