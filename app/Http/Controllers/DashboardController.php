<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\BookIssue;
use App\Models\Event;
use App\Models\Exam;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\Notice;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentActivity;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $year = current_academic_year();

        // ---- KPI cards ----
        $kpis = [
            'students' => Student::whereNot('status', 'inactive')->count(),
            'teachers' => Teacher::where('status', 'active')->count(),
            'classes' => SchoolClass::count(),
            'today' => $this->todayAttendance(),
            'pendingFees' => FeeInvoice::where('status', '!=', 'paid')->get()->sum(fn ($i) => $i->due_amount),
            'monthlyCollection' => FeePayment::whereYear('paid_on', now()->year)
                ->whereMonth('paid_on', now()->month)
                ->sum('amount'),
        ];

        // ---- Charts ----
        $studentGrowth = Student::where('admission_date', '>=', now()->subYears(5))
            ->selectRaw("DATE_FORMAT(admission_date, '%Y') as yr, COUNT(*) as total")
            ->groupBy('yr')
            ->orderBy('yr')
            ->pluck('total', 'yr');

        $studentGrowth = $this->fillYears($studentGrowth->toArray(), 5);

        $feeByMonth = FeePayment::where('paid_on', '>=', now()->subMonths(11)->startOfMonth())
            ->selectRaw("DATE_FORMAT(paid_on, '%Y-%m') as ym, SUM(amount) as total")
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total', 'ym');

        $feeByMonth = $this->fillMonths($feeByMonth->toArray(), 12);

        $attendanceTrend = $this->attendanceTrend(30);
        $attendanceMix = Attendance::where('date', '>=', now()->subDays(7))
            ->selectRaw("status, COUNT(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        $examPerformance = Exam::where('status', 'completed')
            ->withCount('marks')
            ->orderByDesc('ends_on')
            ->limit(6)
            ->get()
            ->map(function ($exam) {
                $avg = $exam->marks()
                    ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
                    ->selectRaw('AVG(marks.obtained_marks / subjects.full_marks * 100) as avg_pct')
                    ->value('avg_pct');

                return ['name' => $exam->name, 'avg' => round((float) $avg, 1)];
            });

        // ---- Smart alerts ----
        $threshold = (int) school_setting('attendance_threshold', 75);
        $alerts = [];

        $lowAttendance = $this->lowAttendanceStudents(30, $threshold);
        if (count($lowAttendance)) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => 'bi-arrow-down-circle',
                'title' => count($lowAttendance).' student(s) below '.$threshold.'% attendance',
                'body' => 'Students flagged "Needs Attention" — review them in attendance analytics.',
                'url' => route('attendance.analytics').'#low-attendance',
            ];
        }

        $pendingFeeCount = FeeInvoice::where('status', '!=', 'paid')->count();
        if ($pendingFeeCount) {
            $alerts[] = [
                'type' => 'warning',
                'icon' => 'bi-cash-stack',
                'title' => $pendingFeeCount.' invoice(s) with pending balance',
                'body' => money($kpis['pendingFees']).' still to be collected this term.',
                'url' => route('finance.invoices', ['status' => 'unpaid']),
            ];
        }

        $upcomingExams = Exam::where('status', '!=', 'completed')->where('starts_on', '>=', today())->orderBy('starts_on')->take(3)->get();
        foreach ($upcomingExams as $exam) {
            $alerts[] = [
                'type' => 'info',
                'icon' => 'bi-journal-check',
                'title' => $exam->name.' starts '.$exam->starts_on->format('j M Y'),
                'body' => ($exam->schoolClass?->name ?? 'All classes').' — '.$exam->starts_on->diffForHumans(),
                'url' => route('exams.index'),
            ];
        }

        $upcomingEvents = Event::where('event_date', '>=', today())->orderBy('event_date')->take(3)->get();
        foreach ($upcomingEvents as $event) {
            $alerts[] = [
                'type' => 'success',
                'icon' => 'bi-calendar-heart',
                'title' => $event->title,
                'body' => $event->event_date->format('l, j M Y').($event->location ? ' · '.$event->location : ''),
                'url' => route('events.index'),
            ];
        }

        $overdueBooks = BookIssue::overdue()->with('book')->get();
        if ($overdueBooks->count()) {
            $alerts[] = [
                'type' => 'danger',
                'icon' => 'bi-journal-x',
                'title' => $overdueBooks->count().' overdue library book(s)',
                'body' => 'Issued copies past their due date — e.g. “'.$overdueBooks->first()->book?->title.'”. Collect returns or charge fines.',
                'url' => route('library.issues', ['scope' => 'overdue']),
            ];
        }

        // ---- Recent activity (latest events across the school) ----
        $recentActivities = StudentActivity::with(['student:id,name,photo,student_id'])
            ->latest()
            ->take(8)
            ->get();

        $recentNotices = Notice::where('is_published', true)->latest()->take(5)->get();

        $quickStats = [
            'students_active' => Student::whereIn('status', ['active', 'admitted', 'promoted'])->count(),
            'girls' => Student::where('gender', 'female')->whereIn('status', ['active', 'admitted', 'promoted'])->count(),
            'teachers' => Teacher::count(),
            'staff' => \App\Models\Staff::count(),
        ];

        return view('dashboard', compact(
            'kpis', 'studentGrowth', 'feeByMonth', 'attendanceTrend', 'attendanceMix',
            'examPerformance', 'alerts', 'recentActivities', 'recentNotices', 'quickStats', 'year'
        ));
    }

    protected function todayAttendance(): array
    {
        $today = today();
        $total = Attendance::whereDate('date', $today)->count();

        if ($total === 0) {
            return ['total' => 0, 'pct' => null];
        }

        $presentish = Attendance::whereDate('date', $today)
            ->whereIn('status', ['present', 'late'])
            ->count();

        return ['total' => $total, 'pct' => round($presentish / $total * 100, 1)];
    }

    protected function attendanceTrend(int $days): array
    {
        $rows = Attendance::where('date', '>=', today()->subDays($days))
            ->selectRaw("date, SUM(status IN ('present','late')) as p, COUNT(*) as t")
            ->groupBy('date')
            ->get()
            ->keyBy(fn ($r) => $r->date->format('Y-m-d'));

        $trend = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $key = today()->subDays($i)->format('Y-m-d');
            $label = today()->subDays($i)->format('d M');
            $row = $rows->get($key);
            $trend[$label] = $row && $row->t > 0 ? round($row->p / $row->t * 100, 1) : null;
        }

        return $trend;
    }

    protected function lowAttendanceStudents(int $days, int $threshold): array
    {
        return Student::query()
            ->whereIn('status', ['active', 'admitted', 'promoted'])
            ->whereHas('attendances', function ($q) use ($days) {
                $q->where('date', '>=', today()->subDays($days));
            })
            ->withCount(['attendances as total_days' => fn ($q) => $q->where('date', '>=', today()->subDays($days))])
            ->withCount(['attendances as present_days' => fn ($q) => $q->where('date', '>=', today()->subDays($days))->whereIn('status', ['present', 'late'])])
            ->get()
            ->filter(fn ($s) => $s->total_days >= 5 && $s->present_days / $s->total_days * 100 < $threshold)
            ->take(6)
            ->values()
            ->toArray();
    }

    protected function fillYears(array $data, int $count): array
    {
        $result = [];
        for ($i = $count - 1; $i >= 0; $i--) {
            $key = (string) today()->subYears($i)->year;
            $result[$key] = (int) ($data[$key] ?? 0);
        }

        return $result;
    }

    protected function fillMonths(array $data, int $count): array
    {
        $result = [];
        for ($i = $count - 1; $i >= 0; $i--) {
            $key = today()->subMonths($i)->format('Y-m');
            $result[$key] = round((float) ($data[$key] ?? 0), 2);
        }

        return $result;
    }
}
