<?php
namespace App\Services;

use App\Models\Result;

class CourseAnalyticsService
{
    public static function getStats($courseId)
    {
        return [
            'highest' => Result::where('course_id', $courseId)->max('score'),
            'lowest' => Result::where('course_id', $courseId)->min('score'),
        ];
    }
}