<?php

namespace App\Support;

use App\Models\{Attendance, Exam, FeeAssignment, Mark, Student, Subject};
use Illuminate\Support\Facades\DB;

class PerformanceAnalyzer
{
    public static function analyzeStudent(Student $student): array
    {
        // Attendance Score (0-100)
        $attDays = Attendance::where('student_id', $student->id)->count();
        $presentDays = Attendance::where('student_id', $student->id)->whereIn('status', ['present', 'late'])->count();
        $attendancePct = $attDays > 0 ? round($presentDays / $attDays * 100, 1) : 100;

        // Marks / Academic Score
        $marks = Mark::where('student_id', $student->id)->with('subject')->get();
        $totalObtained = $marks->sum('obtained_marks');
        $totalFull = $marks->sum(fn ($m) => $m->subject->full_marks);
        $academicPct = $totalFull > 0 ? round($totalObtained / $totalFull * 100, 1) : 0;
        $examAvg = $marks->count() ? round($totalObtained / $marks->count(), 1) : 0;

        // Subject-wise performance
        $subjectPerf = $marks->groupBy('subject_id')->map(function ($rows) {
            $subject = $rows->first()->subject;
            $avg = round($rows->avg('obtained_marks'), 1);
            $full = $subject->full_marks;
            return [
                'subject' => $subject->name,
                'avg' => $avg,
                'full' => $full,
                'pct' => $full > 0 ? round($avg / $full * 100, 1) : 0,
            ];
        })->values();

        // Exam comparison (previous vs current)
        $exams = Exam::whereHas('marks', fn ($q) => $q->where('student_id', $student->id))
            ->withCount('marks')
            ->orderBy('starts_on')
            ->get();

        $examHistory = $exams->map(function ($exam) use ($student) {
            $m = Mark::where('exam_id', $exam->id)->where('student_id', $student->id)->with('subject')->get();
            $obt = $m->sum('obtained_marks');
            $full = $m->sum(fn ($r) => $r->subject->full_marks);
            $pct = $full > 0 ? round($obt / $full * 100, 1) : 0;
            return ['exam' => $exam->name, 'date' => $exam->starts_on, 'pct' => $pct, 'gpa' => Grade::point($pct)];
        });

        // Improvement / Decline
        $improvement = 0;
        $decline = 0;
        if ($examHistory->count() >= 2) {
            $prev = $examHistory->first()['pct'];
            $curr = $examHistory->last()['pct'];
            $diff = $curr - $prev;
            if ($diff > 0) $improvement = round($diff, 1);
            elseif ($diff < 0) $decline = round(abs($diff), 1);
        }

        // Fee status
        $feeTotal = FeeAssignment::where('student_id', $student->id)->sum('amount');
        $feePaid = FeeAssignment::where('student_id', $student->id)->sum('paid');
        $feeDue = $feeTotal - $feePaid;
        $feeScore = $feeTotal > 0 ? min(100, round($feePaid / $feeTotal * 100, 1)) : 100;

        // Failed subjects
        $failedSubjects = $marks->filter(fn ($m) => $m->obtained_marks < ($m->subject->pass_marks ?? 33))->count();

        // Performance category
        $category = self::categorize($attendancePct, $academicPct, $failedSubjects, $improvement, $decline, $feeDue);

        // Risk factors
        $riskFactors = [];
        if ($attendancePct < 60) $riskFactors[] = 'Critical: Attendance below 60%';
        elseif ($attendancePct < 75) $riskFactors[] = 'Warning: Attendance below 75%';
        if ($academicPct < 33) $riskFactors[] = 'Critical: Average below pass mark';
        elseif ($academicPct < 50) $riskFactors[] = 'Warning: Low academic average';
        if ($failedSubjects >= 2) $riskFactors[] = 'Critical: Failed in ' . $failedSubjects . ' subjects';
        if ($decline > 15) $riskFactors[] = 'Warning: Significant decline (' . $decline . '%)';
        if ($feeDue > 0) $riskFactors[] = 'Info: ৳' . number_format($feeDue) . ' fees outstanding';

        return [
            'student' => $student,
            'attendance_pct' => $attendancePct,
            'academic_pct' => $academicPct,
            'exam_avg' => $examAvg,
            'subject_perf' => $subjectPerf,
            'exam_history' => $examHistory,
            'improvement' => $improvement,
            'decline' => $decline,
            'fee_due' => $feeDue,
            'fee_score' => $feeScore,
            'failed_subjects' => $failedSubjects,
            'category' => $category,
            'risk_factors' => $riskFactors,
        ];
    }

    public static function analyzeAll(?int $classId = null): \Illuminate\Support\Collection
    {
        $students = Student::query()
            ->whereIn('status', ['active', 'promoted'])
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->with(['schoolClass', 'section'])
            ->orderBy('name')
            ->get();

        return $students->map(fn ($s) => self::analyzeStudent($s));
    }

    private static function categorize(float $att, float $acad, int $failed, float $improve, float $decline, float $feeDue): string
    {
        $score = ($att * 0.3) + ($acad * 0.5) + (max(0, 100 - $feeDue / 100) * 0.2);

        if ($score >= 75 && $failed === 0 && $decline < 10) return 'excellent';
        if ($score >= 60 && $failed <= 1) return 'good';
        if ($score >= 45 && $failed <= 2) return 'average';
        if ($score >= 30 || $failed >= 2 || $decline > 15) return 'needs_improvement';
        return 'at_risk';
    }
}
