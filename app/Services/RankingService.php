<?php

namespace App\Services;

use App\Models\Result;

class RankingService
{
    public static function forCourse($courseId)
    {
        return Result::with('student')
            ->where('course_id', $courseId)
            ->orderByDesc('score')
            ->get()
            ->map(function ($result, $index) {
                return [
                    'rank' => $index + 1,
                    'student' => $result->student->matric_number,
                    'score' => $result->score,
                ];
            });
    }
}