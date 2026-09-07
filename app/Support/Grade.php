<?php

namespace App\Support;

use App\Models\GradingRule;

class Grade
{
    public static function letter(float $percentage): string
    {
        $rule = GradingRule::getDefault();
        if ($rule) {
            $grade = $rule->getGradeForPercentage($percentage);
            if ($grade) {
                return $grade['letter'];
            }
        }
        // Fallback hardcoded (Bangladesh standard)
        return match (true) {
            $percentage >= 80 => 'A+',
            $percentage >= 70 => 'A',
            $percentage >= 60 => 'A-',
            $percentage >= 50 => 'B',
            $percentage >= 40 => 'C',
            $percentage >= 33 => 'D',
            default => 'F',
        };
    }

    public static function point(float $percentage): float
    {
        $rule = GradingRule::getDefault();
        if ($rule) {
            $grade = $rule->getGradeForPercentage($percentage);
            if ($grade) {
                return (float) $grade['point'];
            }
        }
        // Fallback hardcoded (Bangladesh standard)
        return match (true) {
            $percentage >= 80 => 5.0,
            $percentage >= 70 => 4.0,
            $percentage >= 60 => 3.5,
            $percentage >= 50 => 3.0,
            $percentage >= 40 => 2.0,
            $percentage >= 33 => 1.0,
            default => 0.0,
        };
    }

    public static function label(float $percentage): string
    {
        $rule = GradingRule::getDefault();
        if ($rule) {
            $grade = $rule->getGradeForPercentage($percentage);
            if ($grade && $grade['description']) {
                return $grade['description'];
            }
        }
        return match (true) {
            $percentage >= 80 => 'Outstanding',
            $percentage >= 70 => 'Excellent',
            $percentage >= 60 => 'Very Good',
            $percentage >= 50 => 'Good',
            $percentage >= 40 => 'Above Average',
            $percentage >= 33 => 'Pass',
            default => 'Fail',
        };
    }

    public static function isPass(float $percentage): bool
    {
        return $percentage >= 33;
    }
}
