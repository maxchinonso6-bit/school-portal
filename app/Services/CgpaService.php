<?php

namespace App\Services;

class CgpaService
{
    public static function forStudent($student)
    {
        $totalPoints = 0;
        $totalUnits = 0;

        foreach ($student->results as $result) {
            $totalPoints += $result->grade_point * $result->course->units;
            $totalUnits += $result->course->units;
        }

        return $totalUnits ? $totalPoints / $totalUnits : 0;
    }
}