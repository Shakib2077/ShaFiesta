<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\GradingRule;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Support\Grade;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResultController extends Controller
{
    /* ─── Analytics ──────────────────────────────────────────────── */
    public function analytics(Request $request): View
    {
        $examId = $request->filled('exam_id') ? (int) $request->exam_id : null;
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;
        $sectionId = $request->filled('section_id') ? (int) $request->section_id : null;

        $exams = Exam::orderByDesc('starts_on')->get();
        $classes = SchoolClass::orderBy('name')->get();

        $marks = Mark::query()
            ->with(['student', 'subject'])
            ->when($examId, fn ($q) => $q->where('exam_id', $examId))
            ->get();

        // Per-student aggregation
        $studentResults = $marks->groupBy('student_id')->map(function ($rows) {
            $student = $rows->first()->student;
            $totalObtained = $rows->sum('obtained_marks');
            $totalFull = $rows->sum(fn ($r) => $r->subject->full_marks);
            $pct = $totalFull > 0 ? round($totalObtained / $totalFull * 100, 2) : 0;

            return [
                'student' => $student,
                'total_obtained' => $totalObtained,
                'total_full' => $totalFull,
                'percentage' => $pct,
                'gpa' => Grade::point($pct),
                'grade' => Grade::letter($pct),
                'pass' => Grade::isPass($pct),
                'marks' => $rows,
            ];
        })->sortByDesc('gpa')->values();

        // Merit ranking
        $rank = 0;
        $prevGpa = null;
        $rankings = $studentResults->map(function ($r) use (&$rank, &$prevGpa) {
            if ($prevGpa === null || $r['gpa'] < $prevGpa) {
                $rank++;
            }
            $prevGpa = $r['gpa'];
            $r['rank'] = $rank;
            return $r;
        });

        // Subject-wise performance
        $subjectPerf = $marks->groupBy('subject_id')->map(function ($rows) {
            return [
                'subject' => $rows->first()->subject,
                'avg' => round($rows->avg('obtained_marks'), 1),
                'max' => $rows->max('obtained_marks'),
                'min' => $rows->min('obtained_marks'),
                'count' => $rows->count(),
            ];
        })->values();

        // Top performers
        $topPerformers = $rankings->take(10);

        // Needs attention (below 40%)
        $needsAttention = $rankings->filter(fn ($r) => $r['percentage'] < 40);

        // Exam comparison (if multiple exams)
        $examComparison = collect();
        if ($classId) {
            $examComparison = Exam::where('class_id', $classId)
                ->withCount('marks')
                ->having('marks_count', '>', 0)
                ->get()
                ->map(function ($exam) {
                    $avg = Mark::where('exam_id', $exam->id)->avg('obtained_marks');
                    return [
                        'exam' => $exam,
                        'avg_marks' => round($avg ?? 0, 1),
                    ];
                });
        }

        return view('results.analytics', [
            'exams' => $exams,
            'classes' => $classes,
            'sections' => Section::orderBy('name')->get(),
            'rankings' => $rankings,
            'subjectPerf' => $subjectPerf,
            'topPerformers' => $topPerformers,
            'needsAttention' => $needsAttention,
            'examComparison' => $examComparison,
            'selectedExam' => $examId,
            'selectedClass' => $classId,
            'selectedSection' => $sectionId,
            'totalStudents' => $studentResults->count(),
            'averageGpa' => round($studentResults->avg('gpa') ?? 0, 2),
            'passRate' => $studentResults->count() > 0
                ? round($studentResults->where('pass', true)->count() / $studentResults->count() * 100, 1)
                : 0,
        ]);
    }

    /* ─── Single Student Result ─────────────────────────────────── */
    public function studentResult(Request $request, Student $student): View
    {
        $examId = $request->filled('exam_id') ? (int) $request->exam_id : null;

        $marks = Mark::where('student_id', $student->id)
            ->when($examId, fn ($q) => $q->where('exam_id', $examId))
            ->with(['exam', 'subject'])
            ->get();

        $byExam = $marks->groupBy('exam_id')->map(function ($rows) {
            $totalObtained = $rows->sum('obtained_marks');
            $totalFull = $rows->sum(fn ($r) => $r->subject->full_marks);
            $pct = $totalFull > 0 ? round($totalObtained / $totalFull * 100, 2) : 0;
            return [
                'exam' => $rows->first()->exam,
                'marks' => $rows,
                'total_obtained' => $totalObtained,
                'total_full' => $totalFull,
                'percentage' => $pct,
                'gpa' => Grade::point($pct),
                'grade' => Grade::letter($pct),
            ];
        })->values();

        return view('results.student-result', compact('student', 'byExam'));
    }

    /* ─── Report Card PDF (single) ──────────────────────────────── */
    public function reportCard(Request $request, Student $student): \Symfony\Component\HttpFoundation\Response
    {
        $request->validate(['exam_id' => 'required|exists:exams,id']);
        $exam = Exam::with('academicYear')->findOrFail($request->exam_id);

        $marks = Mark::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->with('subject')
            ->get();

        $totalObtained = $marks->sum('obtained_marks');
        $totalFull = $marks->sum(fn ($r) => $r->subject->full_marks);
        $pct = $totalFull > 0 ? round($totalObtained / $totalFull * 100, 2) : 0;

        // Attendance
        $totalDays = \App\Models\Attendance::where('student_id', $student->id)
            ->where('status', 'present')->count();
        $lateDays = \App\Models\Attendance::where('student_id', $student->id)
            ->where('status', 'late')->count();

        // Rank within class
        $allStudents = Student::where('class_id', $student->class_id)
            ->where('section_id', $student->section_id)
            ->whereIn('status', ['active', 'promoted'])
            ->get();

        $rankings = [];
        foreach ($allStudents as $s) {
            $sMarks = Mark::where('exam_id', $exam->id)->where('student_id', $s->id)->get();
            $sTotal = $sMarks->sum('obtained_marks');
            $sFull = $sMarks->sum(fn ($r) => $r->subject->full_marks);
            $rankings[$s->id] = $sFull > 0 ? round($sTotal / $sFull * 100, 2) : 0;
        }
        arsort($rankings);
        $position = array_search($student->id, array_keys($rankings)) + 1;

        $pdf = Pdf::loadView('results.report-card-pdf', [
            'student' => $student,
            'exam' => $exam,
            'marks' => $marks,
            'totalObtained' => $totalObtained,
            'totalFull' => $totalFull,
            'percentage' => $pct,
            'gpa' => Grade::point($pct),
            'grade' => Grade::letter($pct),
            'totalDays' => $totalDays + $lateDays,
            'position' => $position,
            'totalStudents' => $allStudents->count(),
        ])->setPaper('a4');

        return $pdf->stream("report-card-{$student->student_id}-{$exam->name}.pdf");
    }

    /* ─── Batch Report Cards ────────────────────────────────────── */
    public function batchReportCards(Request $request): \Symfony\Component\HttpFoundation\Response
    {
        $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'class_id' => 'required|exists:classes,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        $exam = Exam::with('academicYear')->findOrFail($request->exam_id);
        $students = Student::where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->whereIn('status', ['active', 'promoted'])
            ->orderBy('roll')
            ->get();

        $allStudents = $students->pluck('id');
        $allMarks = Mark::where('exam_id', $exam->id)
            ->whereIn('student_id', $allStudents)
            ->with('subject')
            ->get()
            ->groupBy('student_id');

        // Pre-compute rankings
        $rankings = [];
        foreach ($allMarks as $sId => $sMarks) {
            $sTotal = $sMarks->sum('obtained_marks');
            $sFull = $sMarks->sum(fn ($r) => $r->subject->full_marks);
            $rankings[$sId] = $sFull > 0 ? round($sTotal / $sFull * 100, 2) : 0;
        }
        arsort($rankings);
        $rankMap = [];
        $rank = 0;
        $prevPct = null;
        foreach ($rankings as $sId => $pct) {
            if ($prevPct === null || $pct < $prevPct) $rank++;
            $rankMap[$sId] = $rank;
            $prevPct = $pct;
        }

        $pdf = Pdf::loadView('results.report-card-batch-pdf', [
            'students' => $students,
            'exam' => $exam,
            'allMarks' => $allMarks,
            'rankMap' => $rankMap,
            'totalStudents' => $students->count(),
        ])->setPaper('a4');

        return $pdf->stream("report-cards-{$exam->name}.pdf");
    }
}
