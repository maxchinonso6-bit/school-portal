<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Level;
use App\Models\AcademicSession;
use App\Models\StudentSession;
use App\Models\Result;
use App\Services\CgpaService;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('sessions.level')
            ->get()
            ->groupBy(fn ($student) =>
                $student->currentLevel()?->name ?? 'Unassigned'
            );

        $activeSession = AcademicSession::where('is_active', true)->first();

        return view('admin.students.index', compact(
            'students',
            'activeSession'
        ));
    }

    public function create()
    {
        $levels = Level::orderBy('name')->get();

        return view('admin.students.create', compact('levels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'matric_number' => 'required|unique:students',
            'level_id' => 'required|exists:levels,id',
        ]);

        $activeSession = AcademicSession::where('is_active', true)->first();

        if (!$activeSession) {
            return back()->with('error', 'No active academic session found.');
        }

        $student = Student::create($data);

        StudentSession::create([
            'student_id' => $student->id,
            'academic_session_id' => $activeSession->id,
            'level_id' => $data['level_id'],
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student created successfully');
    }

    public function results($id)
    {
        $student = Student::with('sessions.level')->findOrFail($id);

        $results = Result::with('assignment.course')
            ->where('student_id', $id)
            ->get();

        $totalUnits = 0;
        $totalWeighted = 0;

        foreach ($results as $result) {
            $unit = $result->assignment->course->units ?? 0;

            $totalUnits += $unit;
            $totalWeighted += ($unit * $result->grade_point);
        }

        $gpa = $totalUnits > 0
            ? round($totalWeighted / $totalUnits, 2)
            : 0;

        return view('admin.students.results', compact(
            'student',
            'results',
            'gpa',
            'totalUnits'
        ));
    }
    public function cgpa($studentId)
    {
        $student = Student::with('sessions.level')->findOrFail($studentId);

        return response()->json([
            'student' => [
                'name' => $student->name,
                'matric_number' => $student->matric_number,
                'current_level' => $student->currentLevel()?->name,
            ],
            'cgpa' => CgpaService::forStudent($student),
        ]);
    }

    public function classList($levelId)
    {
        $level = Level::findOrFail($levelId);

        $students = Student::with('sessions.level')
            ->whereHas('sessions', function ($q) use ($levelId) {
                $q->where('level_id', $levelId)
                  ->whereNull('ended_at');
            })
            ->orderBy('name')
            ->get();

        $pdf = Pdf::loadView('admin.students.class-list', [
            'students' => $students,
            'level' => $level
        ])->setPaper('a4', 'portrait');

        return $pdf->download($level->name . '_class_list.pdf');
    }

    public function promote($levelId)
    {
        $currentLevel = Level::findOrFail($levelId);

        $nextLevel = Level::where('id', '>', $levelId)
            ->orderBy('id')
            ->first();

        if (!$nextLevel) {
            return back()->with('error', 'No next level found');
        }

        StudentSession::where('level_id', $currentLevel->id)
            ->whereNull('ended_at')
            ->update([
                'level_id' => $nextLevel->id
            ]);

        return back()->with('success', 'Students promoted successfully');
    }
}