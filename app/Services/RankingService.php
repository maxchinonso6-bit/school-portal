<?php

namespace App\Services;

use App\Models\Result;

class RankingService
{
    public static function grade($score)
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

    public static function point($score)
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

    public static function courseStats($assignmentId)
    {
        $results = Result::where('course_assignment_id', $assignmentId);

        return [
            'highest' => $results->max('total'),
            'lowest' => $results->min('total'),
            'average' => round($results->avg('total'), 2),
        ];
    }

    public static function rankInCourse($assignmentId, $studentId)
    {
        $results = Result::where('course_assignment_id', $assignmentId)
            ->orderByDesc('total')
            ->get();

        $rank = 1;

        foreach ($results as $r) {
            if ($r->student_id == $studentId) {
                return $rank;
            }
            $rank++;
        }

        return null;
    }
}