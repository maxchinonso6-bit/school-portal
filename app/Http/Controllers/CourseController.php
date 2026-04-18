<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Services\RankingService;

class CourseController extends Controller
{
    public function store(Request $request)
    {
        $this->authorize('create', Course::class);

    $data = $request->validate([
        'code' => 'required',
        'units' => 'required|integer',
        'level_id' => 'required|exists:levels,id',
        'semester_id' => 'required|exists:semesters,id',
    ]);

    Course::create($data);

        return back()->with('success', 'Course created successfully');
    }
        public function leaderboard($courseId)
        {
            $data = RankingService::forCourse($courseId);

            return response()->json([
                'course_id' => $courseId,
                'leaderboard' => $data
            ]);
        }
}