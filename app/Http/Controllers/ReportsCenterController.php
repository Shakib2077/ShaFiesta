<?php

namespace App\Http\Controllers;

use App\Models\{AcademicYear, SchoolClass, Section, Student, Teacher, Staff, Expense, FeeAssignment, Mark, Exam, Attendance, BookIssue, Salary, Promotion, ActivityLog};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportsCenterController extends Controller
{
    public function index(): View
    {
        return view('reports.center', [
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('name')->get(),
            'sections' => Section::orderBy('name')->get(),
            'exams' => Exam::orderByDesc('starts_on')->get(),
        ]);
    }

    public function generate(Request $request): View|\Symfony\Component\HttpFoundation\Response
    {
        $request->validate(['report_type' => 'required']);
        $type = $request->report_type;
        $query = [];
        if ($request->filled('academic_year_id')) $query['academic_year_id'] = $request->academic_year_id;
        if ($request->filled('class_id')) $query['class_id'] = $request->class_id;
        if ($request->filled('section_id')) $query['section_id'] = $request->section_id;
        if ($request->filled('from')) $query['from'] = $request->from;
        if ($request->filled('to')) $query['to'] = $request->to;

        return match ($type) {
            'students' => view('reports.generated.student-directory', $this->studentReport($query)),
            'attendance' => view('reports.generated.attendance-report', $this->attendanceReport($query)),
            'results' => view('reports.generated.result-report', $this->resultReport($query)),
            'fees' => view('reports.generated.fee-report', $this->feeReport($query)),
            'expenses' => view('reports.generated.expense-report', $this->expenseReport($query)),
            'salary' => view('reports.generated.salary-report', $this->salaryReport($query)),
            'library' => view('reports.generated.library-report', $this->libraryReport($query)),
            'transport' => view('reports.generated.transport-report', $this->transportReport($query)),
            'admissions' => view('reports.generated.admission-report', $this->admissionReport($query)),
            'promotions' => view('reports.generated.promotion-report', $this->promotionReport($query)),
            default => view('reports.center'),
        };
    }

    public function exportPdf(Request $request): \Symfony\Component\HttpFoundation\Response
    {
        $data = $this->getReportData($request);
        $pdf = Pdf::loadView('reports.pdf-export', $data)->setPaper('a4');
        return $pdf->stream("report-{$request->report_type}.pdf");
    }

    protected function getReportData(Request $request): array
    {
        return $this->generate($request)->getData();
    }

    private function studentReport(array $q): array {
        $students = Student::with(['schoolClass', 'section', 'academicYear'])
            ->when(isset($q['class_id']), fn($qr) => $qr->where('class_id', $q['class_id']))
            ->when(isset($q['section_id']), fn($qr) => $qr->where('section_id', $q['section_id']))
            ->orderBy('name')->get();
        return ['students' => $students, 'title' => 'Student Directory', 'type' => 'students'];
    }

    private function attendanceReport(array $q): array {
        $query = Attendance::with(['student', 'student.schoolClass', 'student.section']);
        if (isset($q['from'])) $query->where('date', '>=', $q['from']);
        if (isset($q['to'])) $query->where('date', '<=', $q['to']);
        if (isset($q['class_id'])) $query->whereHas('student', fn($s) => $s->where('class_id', $q['class_id']));
        $records = $query->orderByDesc('date')->get();
        $summary = $records->groupBy('student_id')->map(fn($r) => ['student' => $r->first()->student, 'present' => $r->where('status','present')->count(), 'absent' => $r->where('status','absent')->count(), 'late' => $r->where('status','late')->count(), 'total' => $r->count()]);
        return ['summary' => $summary, 'title' => 'Attendance Report', 'type' => 'attendance'];
    }

    private function resultReport(array $q): array {
        $marks = Mark::with(['student', 'subject', 'exam'])
            ->when(isset($q['class_id']), fn($qr) => $qr->whereHas('student', fn($s) => $s->where('class_id', $q['class_id'])))
            ->get();
        return ['marks' => $marks, 'title' => 'Result Report', 'type' => 'results'];
    }

    private function feeReport(array $q): array {
        $assignments = FeeAssignment::with(['student', 'feeStructure'])
            ->when(isset($q['class_id']), fn($qr) => $qr->whereHas('student', fn($s) => $s->where('class_id', $q['class_id'])))
            ->get();
        return ['assignments' => $assignments, 'title' => 'Fee Report', 'type' => 'fees'];
    }

    private function expenseReport(array $q): array {
        $expenses = Expense::query()
            ->when(isset($q['from']), fn($qr) => $qr->where('date', '>=', $q['from']))
            ->when(isset($q['to']), fn($qr) => $qr->where('date', '<=', $q['to']))
            ->latest('date')->get();
        return ['expenses' => $expenses, 'title' => 'Expense Report', 'type' => 'expenses'];
    }

    private function salaryReport(array $q): array {
        $salaries = Salary::with('employee')
            ->when(isset($q['from']), fn($qr) => $qr->where('month', '>=', $q['from']))
            ->when(isset($q['to']), fn($qr) => $qr->where('month', '<=', $q['to']))
            ->orderByDesc('month')->get();
        return ['salaries' => $salaries, 'title' => 'Salary Report', 'type' => 'salary'];
    }

    private function libraryReport(array $q): array {
        $issues = BookIssue::with(['book', 'student'])->latest('issue_date')->get();
        return ['issues' => $issues, 'title' => 'Library Report', 'type' => 'library'];
    }

    private function transportReport(array $q): array {
        $buses = \App\Models\Bus::withCount('students')->get();
        return ['buses' => $buses, 'title' => 'Transport Report', 'type' => 'transport'];
    }

    private function admissionReport(array $q): array {
        $students = Student::with(['schoolClass', 'section'])
            ->when(isset($q['academic_year_id']), fn($qr) => $qr->where('academic_year_id', $q['academic_year_id']))
            ->orderBy('admission_date')->get();
        return ['students' => $students, 'title' => 'Admission Report', 'type' => 'admissions'];
    }

    private function promotionReport(array $q): array {
        $promotions = Promotion::with(['student', 'fromClass', 'toClass', 'fromSection', 'toSection'])->latest()->get();
        return ['promotions' => $promotions, 'title' => 'Promotion Report', 'type' => 'promotions'];
    }
}
