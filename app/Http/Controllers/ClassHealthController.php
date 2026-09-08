<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\FeeAssignment;
use App\Models\Mark;
use App\Models\Promotion;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassHealthController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        $academicYearId = $request->filled('academic_year_id')
            ? (int) $request->academic_year_id
            : (current_academic_year()?->id);

        $classHealth = $this->calculateAllClassHealth($academicYearId);

        return view('health.index', [
            'classHealth' => $classHealth,
            'academicYears' => \App\Models\AcademicYear::orderByDesc('start_date')->get(),
            'academicYearId' => $academicYearId,
        ]);
    }

    public function show(Request $request, SchoolClass $class): \Illuminate\View\View
    {
        $academicYearId = $request->filled('academic_year_id')
            ? (int) $request->academic_year_id
            : (current_academic_year()?->id);

        $detail = $this->calculateClassDetail($class->id, $academicYearId);

        return view('health.show', [
            'class' => $class,
            'detail' => $detail,
            'academicYearId' => $academicYearId,
        ]);
    }

    protected function calculateAllClassHealth(?int $yearId): \Illuminate\Support\Collection
    {
        $classes = SchoolClass::with('sections')->orderBy('name')->get();

        return $classes->map(function ($class) use ($yearId) {
            $sections = $class->sections;
            $studentIds = Student::where('class_id', $class->id)
                ->whereIn('status', ['active', 'admitted', 'promoted'])
                ->pluck('id');

            if ($studentIds->isEmpty()) {
                return [
                    'class' => $class,
                    'student_count' => 0,
                    'attendance_score' => 0,
                    'academic_score' => 0,
                    'fee_score' => 0,
                    'status_score' => 100,
                    'overall' => 0,
                    'category' => 'healthy',
                ];
            }

            // Attendance Score
            $totalAtt = Attendance::whereIn('student_id', $studentIds)->count();
            $presentAtt = Attendance::whereIn('student_id', $studentIds)
                ->whereIn('status', ['present', 'late'])->count();
            $attendanceScore = $totalAtt > 0 ? round($presentAtt / $totalAtt * 100) : 0;

            // Academic Score
            $marks = Mark::whereIn('student_id', $studentIds)
                ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
                ->selectRaw('AVG(marks.obtained_marks / subjects.full_marks * 100) as avg_pct')
                ->value('avg_pct');
            $academicScore = round((float) $marks);

            // Fee Score
            $totalFees = FeeAssignment::whereIn('student_id', $studentIds)->sum(DB::raw('amount - discount'));
            $paidFees = FeeAssignment::whereIn('student_id', $studentIds)->sum('paid');
            $feeScore = $totalFees > 0 ? round($paidFees / $totalFees * 100) : 100;

            // Status Score (percentage of active students)
            $totalStudents = Student::where('class_id', $class->id)->count();
            $activeStudents = Student::where('class_id', $class->id)
                ->whereIn('status', ['active', 'admitted', 'promoted'])->count();
            $statusScore = $totalStudents > 0 ? round($activeStudents / $totalStudents * 100) : 100;

            // Overall
            $overall = round(($attendanceScore * 0.30) + ($academicScore * 0.35) + ($feeScore * 0.20) + ($statusScore * 0.15));

            $category = match (true) {
                $overall >= 75 => 'healthy',
                $overall >= 50 => 'needs_attention',
                default => 'critical',
            };

            return [
                'class' => $class,
                'student_count' => $studentIds->count(),
                'attendance_score' => $attendanceScore,
                'academic_score' => $academicScore,
                'fee_score' => $feeScore,
                'status_score' => $statusScore,
                'overall' => $overall,
                'category' => $category,
            ];
        });
    }

    protected function calculateClassDetail(int $classId, ?int $yearId): array
    {
        $students = Student::where('class_id', $classId)
            ->whereIn('status', ['active', 'admitted', 'promoted'])
            ->with(['section', 'attendances', 'marks.subject', 'feeAssignments'])
            ->get();

        $studentDetails = $students->map(function ($student) {
            $totalAtt = $student->attendances->count();
            $presentAtt = $student->attendances->whereIn('status', ['present', 'late'])->count();
            $attPct = $totalAtt > 0 ? round($presentAtt / $totalAtt * 100, 1) : null;

            $totalMarks = $student->marks->sum(fn ($m) => $m->subject?->full_marks ?? 0);
            $obtainedMarks = $student->marks->sum('obtained_marks');
            $gpa = $totalMarks > 0 ? round($obtainedMarks / $totalMarks * 100, 1) : null;

            $totalFees = $student->feeAssignments->sum(fn ($f) => $f->amount - $f->discount);
            $paidFees = $student->feeAssignments->sum('paid');
            $feeDue = $totalFees - $paidFees;

            // Individual health score
            $attScore = $attPct ?? 100;
            $acaScore = $gpa ?? 100;
            $feeScore = $totalFees > 0 ? round($paidFees / $totalFees * 100) : 100;
            $health = round(($attScore * 0.35) + ($acaScore * 0.35) + ($feeScore * 0.30));

            return [
                'student' => $student,
                'attendance_pct' => $attPct,
                'gpa' => $gpa,
                'fee_total' => $totalFees,
                'fee_paid' => $paidFees,
                'fee_due' => $feeDue,
                'health' => $health,
                'category' => match (true) {
                    $health >= 75 => 'healthy',
                    $health >= 50 => 'needs_attention',
                    default => 'critical',
                },
            ];
        })->sortBy('health')->values();

        // Section breakdown
        $sectionHealth = $students->groupBy('section_id')->map(function ($sectionStudents, $sectionId) {
            $section = Section::find($sectionId);
            $count = $sectionStudents->count();
            $avgHealth = $count > 0 ? round($sectionStudents->avg(fn ($s) => $s->attendances->count() > 0 ? ($s->attendances->whereIn('status', ['present', 'late'])->count() / $s->attendances->count() * 100) : 100) * 0.35 + 100 * 0.65) : 0;

            return [
                'section' => $section,
                'count' => $count,
                'avg_health' => $avgHealth,
            ];
        })->values();

        return [
            'students' => $studentDetails,
            'sections' => $sectionHealth,
            'total' => $students->count(),
            'healthy' => $studentDetails->where('category', 'healthy')->count(),
            'needs_attention' => $studentDetails->where('category', 'needs_attention')->count(),
            'critical' => $studentDetails->where('category', 'critical')->count(),
        ];
    }
}
