<?php
namespace App\Services;
class GradeService
{
    public static function getGrade(float $score): string
    {
        return match (true) {
            $score >= 70 => 'A',
            $score >= 60 => 'B',
            $score >= 50 => 'C',
            $score >= 45 => 'D',
            default => 'F',
        };
    }

    public static function getGradePoint(string $grade): int
    {
        return match ($grade) {
            'A' => 5,
            'B' => 4,
            'C' => 3,
            'D' => 2,
            default => 0,
        };
    }
}