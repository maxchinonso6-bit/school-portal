<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Level;
use App\Models\Semester;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        $levels = $student->studentLevels->pluck('level.name', 'level.id');
        $semesters = Semester::all()->pluck('name', 'id');

        $coursesQuery = $student->courses()->with('level', 'semester');

        if (request('level_id')) {
            $coursesQuery->where('level_id', request('level_id'));
        }

        if (request('semester_id')) {
            $coursesQuery->where('semester_id', request('semester_id'));
        }

        $courses = $coursesQuery->get();

        return view('student.dashboard', compact('courses', 'levels', 'semesters'));
    }
}