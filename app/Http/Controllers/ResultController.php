<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\AcademicSession;
use App\Models\CourseAssignment;
use App\Models\Student;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    /**
     * Show result entry page
     */
    public function create()
    {
        $levels = Level::orderBy('name')->get();
        $sessions = AcademicSession::orderByDesc('id')->get();
        $assignments = CourseAssignment::with('course')->get();

        return view('admin.results.create', compact(
            'levels',
            'sessions',
            'assignments'
        ));
    }

    /**
     * Load students for selected level + course
     */
    public function load(Request $request)
    {
        $request->validate([
            'level_id' => 'required|exists:levels,id',
            'course_assignment_id' => 'required|exists:course_assignments,id',
            'session_id' => 'required|exists:academic_sessions,id',
        ]);

        $levels = Level::all();
        $sessions = AcademicSession::all();
        $assignments = CourseAssignment::with('course')->get();

        $assignment = CourseAssignment::with('course')
            ->findOrFail($request->course_assignment_id);

        $students = Student::whereHas('sessions', function ($q) use ($request) {
                $q->where('level_id', $request->level_id)
                  ->where('academic_session_id', $request->session_id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.results.create', compact(
            'levels',
            'sessions',
            'assignments',
            'assignment',
            'students'
        ));
    }

    /**
     * Store results and redirect to broadsheet
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_assignment_id' => 'required|exists:course_assignments,id',
            'results' => 'required|array',
            'level_id' => 'required|exists:levels,id',
            'session_id' => 'required|exists:academic_sessions,id',
        ]);

        DB::transaction(function () use ($request) {

            foreach ($request->results as $row) {

                $ca = max(0, min(30, (int) $row['ca_score']));
                $exam = max(0, min(70, (int) $row['exam_score']));
                $total = $ca + $exam;

                Result::updateOrCreate(
                    [
                        'student_id' => $row['student_id'],
                        'course_assignment_id' => $request->course_assignment_id,
                    ],
                    [
                        'ca_score' => $ca,
                        'exam_score' => $exam,
                        'total' => $total,
                        'grade' => $this->grade($total),
                        'grade_point' => $this->point($total),
                        'academic_session_id' => $request->session_id,
                    ]
                );
            }
        });

        return redirect()->route('admin.results.index', [
            'level_id' => $request->level_id,
            'session_id' => $request->session_id,
        ])->with('success', 'Results saved successfully.');
    }

    /**
     * Show broadsheet (MAIN OUTPUT PAGE)
     */
    public function index(Request $request)
    {
        $request->validate([
            'level_id' => 'required|exists:levels,id',
            'session_id' => 'required|exists:academic_sessions,id',
        ]);

        $level = Level::findOrFail($request->level_id);
        $session = AcademicSession::findOrFail($request->session_id);

        // Courses for this level
        $assignments = CourseAssignment::with('course')
            ->where('level_id', $level->id)
            ->get();

        $courses = $assignments->map(function ($a) {
            return (object)[
                'assignment_id' => $a->id,
                'code' => $a->course->code,
            ];
        });

        // Students
        $students = Student::whereHas('sessions', function ($q) use ($level, $session) {
                $q->where('level_id', $level->id)
                  ->where('academic_session_id', $session->id);
            })
            ->with(['results' => function ($q) use ($assignments, $session) {
                $q->whereIn('course_assignment_id', $assignments->pluck('id'))
                  ->where('academic_session_id', $session->id);
            }])
            ->get();

        // Compute totals
        foreach ($students as $student) {

            $total = 0;
            $count = 0;

            foreach ($courses as $course) {
                $res = $student->results
                    ->where('course_assignment_id', $course->assignment_id)
                    ->first();

                if ($res) {
                    $total += $res->total;
                    $count++;
                }
            }

            $student->total_score = $total;
            $student->average_score = $count ? $total / $count : 0;

            // Basic GPA (upgrade later)
            $student->gpa = round($student->average_score / 20, 2);
            $student->cgpa = $student->gpa;
        }

        // Ranking
        $students = $students->sortByDesc('total_score')->values();

        foreach ($students as $index => $student) {
            $student->position = $index + 1;
        }

        return view('admin.results.index', compact(
            'students',
            'courses',
            'level',
            'session'
        ));
    }

    private function grade($score)
    {
        return match (true) {
            $score >= 70 => 'A',
            $score >= 60 => 'B',
            $score >= 50 => 'C',
            $score >= 45 => 'D',
            $score >= 40 => 'E',
            default => 'F',
        };
    }

    private function point($score)
    {
        return match (true) {
            $score >= 70 => 5,
            $score >= 60 => 4,
            $score >= 50 => 3,
            $score >= 45 => 2,
            $score >= 40 => 1,
            default => 0,
        };
    }
}