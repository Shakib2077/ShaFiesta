<?php

namespace App\Support;

use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Expense;
use App\Models\FeeAssignment;
use App\Models\FeeInvoice;
use App\Models\FeePayment;
use App\Models\Mark;
use App\Models\Salary;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SchoolKPI
{
    public static function calculate(): array
    {
        return Cache::remember('school_kpi_data', 300, function () {
            $now = now();

            // Student KPIs
            $totalStudents = Student::whereIn('status', ['active', 'admitted', 'promoted'])->count();
            $lastMonthStudents = Student::whereIn('status', ['active', 'admitted', 'promoted'])
                ->where('admission_date', '<=', now()->subMonth())->count();
            $studentGrowth = $lastMonthStudents > 0
                ? round(($totalStudents - $lastMonthStudents) / $lastMonthStudents * 100, 1) : 0;

            // Attendance — single query
            $attStats = Attendance::whereDate('date', today())
                ->selectRaw("COUNT(*) as total, SUM(status IN ('present','late')) as presentish")
                ->first();
            $attendancePct = $attStats->total > 0 ? round($attStats->presentish / $attStats->total * 100, 1) : 0;

            // 30-day attendance — single query
            $monthAtt = Attendance::where('date', '>=', now()->subDays(30))
                ->selectRaw("COUNT(*) as total, SUM(status IN ('present','late')) as presentish")
                ->first();
            $monthAttPct = $monthAtt->total > 0 ? round($monthAtt->presentish / $monthAtt->total * 100, 1) : 0;

            // Fee Collection — DB aggregation
            $totalCollection = FeePayment::whereYear('paid_on', $now->year)
                ->whereMonth('paid_on', $now->month)->sum('amount');

            $pendingFees = FeeInvoice::where('status', '!=', 'paid')
                ->get()
                ->sum(fn ($i) => $i->due_amount);

            $totalAssigned = FeeAssignment::sum(DB::raw('amount - discount'));
            $totalPaid = FeeAssignment::sum('paid');
            $feeCollectionPct = $totalAssigned > 0 ? round($totalPaid / $totalAssigned * 100, 1) : 0;

            // Expenses
            $monthlyExpense = Expense::whereYear('date', $now->year)
                ->whereMonth('date', $now->month)->sum('amount');
            $monthlySalary = Salary::where('month', $now->format('Y-m'))->sum('net_salary');
            $netBalance = $totalCollection - $monthlyExpense - $monthlySalary;

            // Forecasting
            $avgMonthlyCollection = FeePayment::where('paid_on', '>=', now()->subMonths(3)->startOfMonth())
                ->selectRaw("SUM(amount) as total, COUNT(DISTINCT DATE_FORMAT(paid_on, '%Y-%m')) as months")
                ->first();
            $forecast = $avgMonthlyCollection->months > 0
                ? round($avgMonthlyCollection->total / $avgMonthlyCollection->months) : 0;

            // Academic Performance — single query
            $avgPerformance = (float) Mark::join('subjects', 'marks.subject_id', '=', 'subjects.id')
                ->selectRaw('AVG(marks.obtained_marks / subjects.full_marks * 100) as avg_pct')
                ->value('avg_pct');
            $avgPerformance = round($avgPerformance, 1);

            // Counts
            $activeTeachers = Teacher::where('status', 'active')->count();
            $totalClasses = SchoolClass::count();
            $totalSubjects = Subject::count();

            return [
                'total_students' => $totalStudents,
                'student_growth' => $studentGrowth,
                'attendance_pct' => $attendancePct,
                'month_attendance_pct' => $monthAttPct,
                'total_collection' => $totalCollection,
                'pending_fees' => $pendingFees,
                'fee_collection_pct' => $feeCollectionPct,
                'monthly_expense' => $monthlyExpense,
                'monthly_salary' => $monthlySalary,
                'net_balance' => $netBalance,
                'forecast' => $forecast,
                'collection_gap' => $forecast - $totalCollection,
                'avg_performance' => $avgPerformance,
                'active_teachers' => $activeTeachers,
                'total_classes' => $totalClasses,
                'total_subjects' => $totalSubjects,
            ];
        });
    }

    public static function monthlyTrends(int $months = 12): array
    {
        return Cache::remember("monthly_trends_{$months}", 300, function () use ($months) {
            $collection = FeePayment::where('paid_on', '>=', now()->subMonths($months)->startOfMonth())
                ->selectRaw("DATE_FORMAT(paid_on, '%Y-%m') as ym, SUM(amount) as total")
                ->groupBy('ym')->orderBy('ym')->pluck('total', 'ym')->toArray();

            $expenses = Expense::where('date', '>=', now()->subMonths($months)->startOfMonth())
                ->selectRaw("DATE_FORMAT(date, '%Y-%m') as ym, SUM(amount) as total")
                ->groupBy('ym')->orderBy('ym')->pluck('total', 'ym')->toArray();

            $labels = [];
            $collData = [];
            $expData = [];
            for ($i = $months - 1; $i >= 0; $i--) {
                $key = now()->subMonths($i)->format('Y-m');
                $labels[] = now()->subMonths($i)->format('M Y');
                $collData[] = round((float)($collection[$key] ?? 0));
                $expData[] = round((float)($expenses[$key] ?? 0));
            }

            return compact('labels', 'collData', 'expData');
        });
    }
}
