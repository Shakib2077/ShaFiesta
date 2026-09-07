<?php

namespace App\Http\Controllers;

use App\Models\{Student, Attendance, Mark, FeeAssignment, Exam, SchoolClass, AcademicYear};
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsEngineController extends Controller
{
    public function index(Request $request): View
    {
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;

        $students = Student::query()
            ->whereIn('status', ['active', 'promoted'])
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->with(['schoolClass', 'section'])
            ->orderBy('name')
            ->get();

        $results = $students->map(fn ($s) => $this->analyzeStudent($s));

        // School Performance Scores
        $totalStudents = $results->count();
        $avgAttendance = $results->avg('attendance_score') ?? 0;
        $avgAcademic = $results->avg('academic_score') ?? 0;
        $avgFee = $results->avg('fee_score') ?? 0;
        $overallScore = round(($avgAttendance + $avgAcademic + $avgFee) / 3, 1);

        $atRisk = $results->filter(fn ($r) => $r['risk_level'] === 'high');
        $mediumRisk = $results->filter(fn ($r) => $r['risk_level'] === 'medium');

        return view('analytics.index', [
            'results' => $results,
            'overallScore' => $overallScore,
            'avgAttendance' => round($avgAttendance, 1),
            'avgAcademic' => round($avgAcademic, 1),
            'avgFee' => round($avgFee, 1),
            'atRisk' => $atRisk,
            'mediumRisk' => $mediumRisk,
            'classes' => SchoolClass::orderBy('name')->get(),
            'selectedClass' => $classId,
            'totalStudents' => $totalStudents,
        ]);
    }

    private function analyzeStudent(Student $student): array
    {
        // Attendance Score (0-100)
        $totalDays = Attendance::where('student_id', $student->id)->count();
        $presentDays = Attendance::where('student_id', $student->id)->where('status', 'present')->count();
        $attendancePct = $totalDays > 0 ? round($presentDays / $totalDays * 100, 1) : 100;
        $attendanceScore = min(100, $attendancePct);

        // Academic Score (0-100)
        $marks = Mark::where('student_id', $student->id)->with('subject')->get();
        $academicScore = 100;
        if ($marks->count()) {
            $totalObtained = $marks->sum('obtained_marks');
            $totalFull = $marks->sum(fn ($r) => $r->subject->full_marks);
            $academicScore = $totalFull > 0 ? round($totalObtained / $totalFull * 100, 1) : 100;
        }

        // Fee Score (0-100)
        $totalFee = FeeAssignment::where('student_id', $student->id)->sum('amount');
        $totalPaid = FeeAssignment::where('student_id', $student->id)->sum('paid');
        $feeScore = $totalFee > 0 ? min(100, round($totalPaid / $totalFee * 100, 1)) : 100;

        // Risk Detection
        $riskFactors = [];
        $riskLevel = 'low';

        if ($attendancePct < 60) { $riskFactors[] = 'Critical: Attendance below 60%'; $riskLevel = 'high'; }
        elseif ($attendancePct < 75) { $riskFactors[] = 'Warning: Attendance below 75%'; if ($riskLevel !== 'high') $riskLevel = 'medium'; }

        if ($academicScore < 33) { $riskFactors[] = 'Critical: Academic performance below pass mark'; $riskLevel = 'high'; }
        elseif ($academicScore < 50) { $riskFactors[] = 'Warning: Low academic performance'; if ($riskLevel !== 'high') $riskLevel = 'medium'; }

        if ($totalFee > 0 && $totalPaid < $totalFee * 0.5) {
            $riskFactors[] = 'Warning: More than 50% fees outstanding';
            if ($riskLevel !== 'high') $riskLevel = 'medium';
        }

        $repeatedAbsences = Attendance::where('student_id', $student->id)->where('status', 'absent')->count();
        if ($repeatedAbsences > 10) { $riskFactors[] = 'Info: ' . $repeatedAbsences . ' absences recorded'; }

        $failedSubjects = $marks->filter(fn ($m) => $m->obtained_marks < ($m->subject->pass_marks ?? 33))->count();
        if ($failedSubjects >= 2) { $riskFactors[] = 'Critical: Failed in ' . $failedSubjects . ' subjects'; $riskLevel = 'high'; }

        return [
            'student' => $student,
            'attendance_score' => $attendanceScore,
            'attendance_pct' => $attendancePct,
            'academic_score' => $academicScore,
            'fee_score' => $feeScore,
            'risk_level' => $riskLevel,
            'risk_factors' => $riskFactors,
        ];
    }
}
