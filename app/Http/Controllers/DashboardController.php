<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\BookIssue;
use App\Models\Event;
use App\Models\Exam;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentActivity;
use App\Models\Teacher;
use App\Support\SmartAlerts;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $year = current_academic_year();

        // ---- KPI cards (all DB-level aggregation, no collection loading) ----
        $kpis = Cache::remember('dashboard_kpis', 60, function () {
            return [
                'students' => Student::whereNot('status', 'inactive')->count(),
                'teachers' => Teacher::where('status', 'active')->count(),
                'classes' => SchoolClass::count(),
                'today' => $this->todayAttendance(),
                'pendingFees' => FeeInvoice::where('status', '!=', 'paid')
                    ->get()
                    ->sum(fn ($i) => $i->due_amount),
                'monthlyCollection' => FeePayment::whereYear('paid_on', now()->year)
                    ->whereMonth('paid_on', now()->month)
                    ->sum('amount'),
            ];
        });

        // ---- Charts (cached 5 min) ----
        $charts = Cache::remember('dashboard_charts', 300, function () {
            $studentGrowth = Student::where('admission_date', '>=', now()->subYears(5))
                ->selectRaw("DATE_FORMAT(admission_date, '%Y') as yr, COUNT(*) as total")
                ->groupBy('yr')->orderBy('yr')
                ->pluck('total', 'yr')->toArray();

            $growth = [];
            for ($i = 4; $i >= 0; $i--) {
                $key = (string) today()->subYears($i)->year;
                $growth[$key] = (int) ($studentGrowth[$key] ?? 0);
            }

            $feeByMonth = FeePayment::where('paid_on', '>=', now()->subMonths(11)->startOfMonth())
                ->selectRaw("DATE_FORMAT(paid_on, '%Y-%m') as ym, SUM(amount) as total")
                ->groupBy('ym')->orderBy('ym')
                ->pluck('total', 'ym')->toArray();

            $fees = [];
            for ($i = 11; $i >= 0; $i--) {
                $key = today()->subMonths($i)->format('Y-m');
                $fees[$key] = round((float) ($feeByMonth[$key] ?? 0), 2);
            }

            $attendanceTrend = $this->attendanceTrend(30);

            $attendanceMix = Attendance::where('date', '>=', now()->subDays(7))
                ->selectRaw("status, COUNT(*) as total")
                ->groupBy('status')
                ->pluck('total', 'status');

            $examPerformance = Exam::where('status', 'completed')
                ->orderByDesc('ends_on')
                ->limit(6)
                ->get()
                ->map(function ($exam) {
                    $avg = Mark::where('exam_id', $exam->id)
                        ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
                        ->selectRaw('AVG(marks.obtained_marks / subjects.full_marks * 100) as avg_pct')
                        ->value('avg_pct');
                    return ['name' => $exam->name, 'avg' => round((float) $avg, 1)];
                });

            return [
                'studentGrowth' => $growth,
                'feeByMonth' => $fees,
                'attendanceTrend' => $attendanceTrend,
                'attendanceMix' => $attendanceMix,
                'examPerformance' => $examPerformance,
            ];
        });

        // ---- Smart alerts (cached 3 min) ----
        $alerts = Cache::remember('dashboard_alerts', 180, function () {
            $alertList = [];
            $threshold = (int) school_setting('attendance_threshold', 75);

            $lowAttendance = $this->lowAttendanceStudents(30, $threshold);
            if (count($lowAttendance)) {
                $alertList[] = [
                    'type' => 'danger', 'icon' => 'bi-arrow-down-circle',
                    'title' => count($lowAttendance).' student(s) below '.$threshold.'% attendance',
                    'body' => 'Students flagged "Needs Attention" — review them in attendance analytics.',
                    'url' => route('attendance.analytics').'#low-attendance',
                ];
            }

            $pendingFeeCount = FeeInvoice::where('status', '!=', 'paid')->count();
            if ($pendingFeeCount) {
                $pendingAmount = FeeInvoice::where('status', '!=', 'paid')
                    ->get()
                    ->sum(fn ($i) => $i->due_amount);
                $alertList[] = [
                    'type' => 'warning', 'icon' => 'bi-cash-stack',
                    'title' => $pendingFeeCount.' invoice(s) with pending balance',
                    'body' => money($pendingAmount).' still to be collected this term.',
                    'url' => route('finance.invoices', ['status' => 'unpaid']),
                ];
            }

            $upcomingExams = Exam::where('status', '!=', 'completed')
                ->where('starts_on', '>=', today())
                ->orderBy('starts_on')->take(3)->get();
            foreach ($upcomingExams as $exam) {
                $alertList[] = [
                    'type' => 'info', 'icon' => 'bi-journal-check',
                    'title' => $exam->name.' starts '.$exam->starts_on->format('j M Y'),
                    'body' => ($exam->schoolClass?->name ?? 'All classes').' — '.$exam->starts_on->diffForHumans(),
                    'url' => route('exams.index'),
                ];
            }

            $upcomingEvents = Event::where('event_date', '>=', today())
                ->orderBy('event_date')->take(3)->get();
            foreach ($upcomingEvents as $event) {
                $alertList[] = [
                    'type' => 'success', 'icon' => 'bi-calendar-heart',
                    'title' => $event->title,
                    'body' => $event->event_date->format('l, j M Y').($event->location ? ' · '.$event->location : ''),
                    'url' => route('events.index'),
                ];
            }

            $overdueBooks = BookIssue::overdue()->count();
            if ($overdueBooks) {
                $alertList[] = [
                    'type' => 'danger', 'icon' => 'bi-journal-x',
                    'title' => $overdueBooks.' overdue library book(s)',
                    'body' => 'Books past their due date — collect returns or charge fines.',
                    'url' => route('library.issues', ['scope' => 'overdue']),
                ];
            }

            return $alertList;
        });

        // ---- Recent activity (small, no cache needed) ----
        $recentActivities = StudentActivity::with(['student:id,name,photo,student_id'])
            ->latest()->take(8)->get();

        $recentNotices = Notice::where('is_published', true)->latest()->take(5)->get();

        $quickStats = Cache::remember('dashboard_quick_stats', 120, function () {
            return [
                'students_active' => Student::whereIn('status', ['active', 'admitted', 'promoted'])->count(),
                'girls' => Student::where('gender', 'female')->whereIn('status', ['active', 'admitted', 'promoted'])->count(),
                'teachers' => Teacher::count(),
                'staff' => \App\Models\Staff::count(),
            ];
        });

        // ---- KPI Analytics (cached 5 min) ----
        $kpi = Cache::remember('school_kpi', 300, fn () => \App\Support\SchoolKPI::calculate());
        $monthlyTrends = Cache::remember('monthly_trends', 300, fn () => \App\Support\SchoolKPI::monthlyTrends(6));

        return view('dashboard', array_merge(
            compact('kpis', 'alerts', 'recentActivities', 'recentNotices', 'quickStats', 'year', 'kpi', 'monthlyTrends'),
            $charts
        ));
    }

    protected function todayAttendance(): array
    {
        $today = today();
        $result = Attendance::whereDate('date', $today)
            ->selectRaw("COUNT(*) as total, SUM(status IN ('present','late')) as presentish")
            ->first();

        if ($result->total === 0) {
            return ['total' => 0, 'pct' => null];
        }

        return ['total' => $result->total, 'pct' => round($result->presentish / $result->total * 100, 1)];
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
            ->whereHas('attendances', fn ($q) => $q->where('date', '>=', today()->subDays($days)))
            ->withCount(['attendances as total_days' => fn ($q) => $q->where('date', '>=', today()->subDays($days))])
            ->withCount(['attendances as present_days' => fn ($q) => $q->where('date', '>=', today()->subDays($days))->whereIn('status', ['present', 'late'])])
            ->get()
            ->filter(fn ($s) => $s->total_days >= 5 && $s->present_days / $s->total_days * 100 < $threshold)
            ->take(6)->values()->toArray();
    }
}
