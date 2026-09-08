<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Book;
use App\Models\BookIssue;
use App\Models\Bus;
use App\Models\Event;
use App\Models\Expense;
use App\Models\FeeAssignment;
use App\Models\FeePayment;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Salary;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Staff;
use App\Models\Notice;
use App\Models\Promotion;
use App\Models\StudentStatusHistory;
use App\Support\SmartAlerts;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonthlyReportController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        return view('reports.monthly', [
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'currentYear' => now()->year,
            'currentMonth' => now()->month,
        ]);
    }

    public function generate(Request $request): \Illuminate\View\View
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:2030',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        $month = (int) $request->month;
        $year = (int) $request->year;
        $academicYearId = $request->academic_year_id ?: (current_academic_year()?->id);

        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $data = $this->collectData($start, $end, $academicYearId);

        return view('reports.monthly-report', array_merge($data, [
            'month' => $month,
            'year' => $year,
            'monthName' => $start->format('F Y'),
            'academicYearId' => $academicYearId,
        ]));
    }

    public function pdf(Request $request): \Symfony\Component\HttpFoundation\Response
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2020|max:2030',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        $month = (int) $request->month;
        $year = (int) $request->year;
        $academicYearId = $request->academic_year_id ?: (current_academic_year()?->id);

        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $data = $this->collectData($start, $end, $academicYearId);

        $pdf = Pdf::loadView('reports.monthly-report-pdf', array_merge($data, [
            'month' => $month,
            'year' => $year,
            'monthName' => $start->format('F Y'),
            'academicYearId' => $academicYearId,
        ]))->setPaper('a4', 'portrait');

        return $pdf->download("SHAFIESTA-Monthly-Report-{$start->format('M-Y')}.pdf");
    }

    protected function collectData(Carbon $start, Carbon $end, ?int $academicYearId): array
    {
        // ── Student Summary ──
        $totalStudents = Student::whereIn('status', ['active', 'admitted', 'promoted'])->count();
        $newAdmissions = Student::where('admission_date', '>=', $start)->where('admission_date', '<=', $end)->count();
        $activeStudents = Student::where('status', 'active')->count();
        $transferred = StudentStatusHistory::where('status', 'transferred')
            ->whereBetween('created_at', [$start, $end])->count();
        $graduated = StudentStatusHistory::where('status', 'graduated')
            ->whereBetween('created_at', [$start, $end])->count();

        // ── Attendance ──
        $totalAttendance = Attendance::whereBetween('date', [$start, $end])->count();
        $presentCount = Attendance::whereBetween('date', [$start, $end])->whereIn('status', ['present', 'late'])->count();
        $absentCount = Attendance::whereBetween('date', [$start, $end])->where('status', 'absent')->count();
        $lateCount = Attendance::whereBetween('date', [$start, $end])->where('status', 'late')->count();
        $leaveCount = Attendance::whereBetween('date', [$start, $end])->where('status', 'leave')->count();
        $attendancePct = $totalAttendance > 0 ? round($presentCount / $totalAttendance * 100, 1) : 0;

        // Low attendance students
        $threshold = (int) school_setting('attendance_threshold', 75);
        $lowAttStudents = Student::query()
            ->whereIn('status', ['active', 'admitted', 'promoted'])
            ->whereHas('attendances', fn ($q) => $q->whereBetween('date', [$start, $end]))
            ->withCount(['attendances as total_att' => fn ($q) => $q->whereBetween('date', [$start, $end])])
            ->withCount(['attendances as present_att' => fn ($q) => $q->whereBetween('date', [$start, $end])->whereIn('status', ['present', 'late'])])
            ->get()
            ->filter(fn ($s) => $s->total_att >= 5 && $s->present_att / $s->total_att * 100 < $threshold)
            ->take(10)
            ->values();

        // ── Academic ──
        $monthMarks = Mark::whereHas('exam', fn ($q) => $q->whereBetween('starts_on', [$start, $end]))
            ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
            ->selectRaw('AVG(marks.obtained_marks / subjects.full_marks * 100) as avg_pct')
            ->value('avg_pct');
        $avgGpa = round((float) $monthMarks, 1);

        $totalExamStudents = Mark::whereHas('exam', fn ($q) => $q->whereBetween('starts_on', [$start, $end]))
            ->distinct('student_id')->count('student_id');
        $passStudents = Mark::whereHas('exam', fn ($q) => $q->whereBetween('starts_on', [$start, $end]))
            ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
            ->whereRaw('marks.obtained_marks >= subjects.pass_marks')
            ->distinct('student_id')->count('student_id');
        $passRate = $totalExamStudents > 0 ? round($passStudents / $totalExamStudents * 100, 1) : 0;
        $failRate = 100 - $passRate;

        // Top performing class
        $classPerformance = SchoolClass::withCount(['students as student_count' => fn ($q) => $q->whereIn('status', ['active', 'admitted', 'promoted'])])
            ->get()
            ->map(function ($class) {
                $avg = Mark::whereIn('student_id', $class->students->pluck('id'))
                    ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
                    ->selectRaw('AVG(marks.obtained_marks / subjects.full_marks * 100) as avg_pct')
                    ->value('avg_pct');
                $class->avg_pct = round((float) $avg, 1);
                return $class;
            })
            ->sortByDesc('avg_pct')
            ->values();
        $topClass = $classPerformance->first();

        // Top students
        $topStudents = Mark::whereHas('exam', fn ($q) => $q->whereBetween('starts_on', [$start, $end]))
            ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
            ->selectRaw('student_id, AVG(marks.obtained_marks / subjects.full_marks * 100) as avg_pct')
            ->groupBy('student_id')
            ->orderByDesc('avg_pct')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $student = Student::find($row->student_id);
                return ['student' => $student, 'avg' => round($row->avg_pct, 1)];
            })
            ->filter(fn ($r) => $r['student']);

        // ── Finance ──
        $feeCollection = FeePayment::whereBetween('paid_on', [$start, $end])->sum('amount');
        $pendingFees = FeeAssignment::where('status', '!=', 'paid')->get()->sum(fn ($a) => $a->amount - $a->discount - $a->paid);
        $totalExpenses = Expense::whereBetween('date', [$start, $end])->sum('amount');
        $salaryExpense = Salary::where('payment_date', '>=', $start)->where('payment_date', '<=', $end)->sum('net_salary');
        $netBalance = $feeCollection - $totalExpenses - $salaryExpense;

        // ── Library ──
        $totalBooks = Book::sum('quantity');
        $booksIssued = BookIssue::whereNull('return_date')->count();
        $overdueBooks = BookIssue::whereNull('return_date')->where('due_date', '<', now())->count();

        // ── Transport ──
        $activeBuses = Bus::count();
        $transportStudents = DB::table('bus_assignments')->distinct('student_id')->count('student_id');

        // ── Events ──
        $eventsConducted = Event::whereBetween('event_date', [$start, $end])->count();
        $upcomingEvents = Event::where('event_date', '>', $end)->orderBy('event_date')->take(5)->get();

        // ── Smart Alerts ──
        $allAlerts = SmartAlerts::detectAll();
        $criticalAlerts = collect($allAlerts)->where('priority', 'critical');
        $warningAlerts = collect($allAlerts)->where('priority', 'warning');

        return compact(
            'totalStudents', 'newAdmissions', 'activeStudents', 'transferred', 'graduated',
            'totalAttendance', 'presentCount', 'absentCount', 'lateCount', 'leaveCount', 'attendancePct',
            'lowAttStudents', 'threshold',
            'avgGpa', 'passRate', 'failRate', 'topClass', 'classPerformance', 'topStudents',
            'feeCollection', 'pendingFees', 'totalExpenses', 'salaryExpense', 'netBalance',
            'totalBooks', 'booksIssued', 'overdueBooks',
            'activeBuses', 'transportStudents',
            'eventsConducted', 'upcomingEvents',
            'allAlerts', 'criticalAlerts', 'warningAlerts',
        );
    }
}
