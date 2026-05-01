<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Level;
use App\Models\Semester;
use App\Models\AcademicSession;
use App\Models\CourseAssignment;
use Illuminate\Http\Request;

class CourseAssignmentController extends Controller
{
    public function index()
    {
        $assignments = CourseAssignment::with(['course', 'session', 'semester', 'level'])
            ->latest()
            ->get();

        return view('admin.course-assignments.index', compact('assignments'));
    }

   public function create()
{
    $courses = \App\Models\Course::all();
    $sessions = \App\Models\AcademicSession::all();
    $semesters = \App\Models\Semester::all();
    $levels = \App\Models\Level::all();

    return view('admin.course-assignments.create', compact(
        'courses',
        'sessions',
        'semesters',
        'levels'
    ));
}
    public function store(Request $request)
    {
        $data = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'academic_session_id' => 'required|exists:academic_sessions,id',
            'semester_id' => 'required|exists:semesters,id',
            'level_id' => 'required|exists:levels,id',
        ]);

        CourseAssignment::create($data);

        return redirect()
            ->route('admin.course-assignments.index')
            ->with('success', 'Course assigned successfully');
    }
}