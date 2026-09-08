<?php

namespace App\Support;

use App\Models\{Attendance, BookIssue, Event, Exam, FeeAssignment, Mark, Notice, SchoolClass, Section, Student, Subject, Teacher, Staff};
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SmartAlerts
{
    public static function detectAll(): array
    {
        return Cache::remember('smart_alerts', 180, function () {
            $alerts = [];
            $alerts = array_merge($alerts, self::lowAttendance());
            $alerts = array_merge($alerts, self::lowMarks());
            $alerts = array_merge($alerts, self::failingStudents());
            $alerts = array_merge($alerts, self::outstandingFees());
            $alerts = array_merge($alerts, self::overdueBooks());
            $alerts = array_merge($alerts, self::upcomingExams());
            $alerts = array_merge($alerts, self::upcomingEvents());
            $alerts = array_merge($alerts, self::expiringNotices());
            $alerts = array_merge($alerts, self::missingInfo());
            $alerts = array_merge($alerts, self::missingDocuments());
            $alerts = array_merge($alerts, self::incompleteMarks());
            return $alerts;
        });
    }

    public static function getStats(): array
    {
        $alerts = self::detectAll();
        return [
            'total' => count($alerts),
            'critical' => count(array_filter($alerts, fn ($a) => $a['priority'] === 'critical')),
            'warning' => count(array_filter($alerts, fn ($a) => $a['priority'] === 'warning')),
            'info' => count(array_filter($alerts, fn ($a) => $a['priority'] === 'info')),
            'success' => count(array_filter($alerts, fn ($a) => $a['priority'] === 'success')),
        ];
    }

    public static function flushCache(): void
    {
        Cache::forget('smart_alerts');
    }

    private static function lowAttendance(): array
    {
        $threshold = (int) school_setting('attendance_threshold', 75);

        // Use raw SQL subquery for better performance
        $students = DB::table('students')
            ->whereIn('students.status', ['active', 'admitted', 'promoted'])
            ->join(DB::raw('(SELECT student_id, COUNT(*) as total_days, SUM(status IN ("present","late")) as present_days FROM attendances WHERE date >= DATE_SUB(CURDATE(), INTERVAL 60 DAY) GROUP BY student_id HAVING total_days >= 5) as att'), 'students.id', '=', 'att.student_id')
            ->whereRaw('(att.present_days / att.total_days * 100) < ?', [$threshold])
            ->select('students.id', 'students.name')
            ->limit(20)
            ->get();

        if ($students->isEmpty()) return [];

        return [[
            'id' => 'low-attendance', 'priority' => 'critical', 'icon' => 'bi-arrow-down-circle', 'color' => 'danger',
            'title' => $students->count() . ' students have attendance below ' . $threshold . '%',
            'body' => 'Students: ' . $students->take(3)->pluck('name')->implode(', ') . ($students->count() > 3 ? '…' : ''),
            'count' => $students->count(), 'url' => route('attendance.analytics'), 'module' => 'attendance',
        ]];
    }

    private static function lowMarks(): array
    {
        $students = DB::table('marks')
            ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
            ->join('students', 'marks.student_id', '=', 'students.id')
            ->whereRaw('marks.obtained_marks < subjects.pass_marks')
            ->whereIn('students.status', ['active', 'promoted'])
            ->select('students.id', 'students.name', DB::raw('COUNT(*) as fail_count'))
            ->groupBy('students.id', 'students.name')
            ->having('fail_count', '>=', 1)
            ->orderByDesc('fail_count')
            ->limit(20)
            ->get();

        if ($students->isEmpty()) return [];

        return [[
            'id' => 'low-marks', 'priority' => 'warning', 'icon' => 'bi-graph-down', 'color' => 'warning',
            'title' => $students->count() . ' students scored below pass marks',
            'body' => 'Students: ' . $students->take(3)->pluck('name')->implode(', ') . ($students->count() > 3 ? '…' : ''),
            'count' => $students->count(), 'url' => route('results.analytics'), 'module' => 'examination',
        ]];
    }

    private static function failingStudents(): array
    {
        $students = DB::table('marks')
            ->join('subjects', 'marks.subject_id', '=', 'subjects.id')
            ->join('students', 'marks.student_id', '=', 'students.id')
            ->whereRaw('marks.obtained_marks < subjects.pass_marks')
            ->whereIn('students.status', ['active', 'promoted'])
            ->select('students.id', 'students.name', DB::raw('COUNT(*) as fail_count'))
            ->groupBy('students.id', 'students.name')
            ->having('fail_count', '>=', 2)
            ->orderByDesc('fail_count')
            ->limit(20)
            ->get();

        if ($students->isEmpty()) return [];

        return [[
            'id' => 'failing-students', 'priority' => 'critical', 'icon' => 'bi-exclamation-triangle', 'color' => 'danger',
            'title' => $students->count() . ' students failed in 2+ subjects',
            'body' => 'Students: ' . $students->take(3)->pluck('name')->implode(', ') . ($students->count() > 3 ? '…' : ''),
            'count' => $students->count(), 'url' => route('results.analytics'), 'module' => 'examination',
        ]];
    }

    private static function outstandingFees(): array
    {
        $pendingCount = FeeAssignment::whereIn('status', ['pending', 'partial', 'overdue'])->count();            $pendingAmount = FeeAssignment::whereIn('status', ['pending', 'partial', 'overdue'])
            ->get()
            ->sum(fn ($a) => $a->amount - $a->discount - $a->paid);

        if ($pendingCount === 0) return [];

        return [[
            'id' => 'pending-fees', 'priority' => 'warning', 'icon' => 'bi-cash-stack', 'color' => 'warning',
            'title' => $pendingCount . ' students have pending fees',
            'body' => '৳' . number_format($pendingAmount, 2) . ' total outstanding balance',
            'count' => $pendingCount, 'url' => route('finance.invoices.fee', ['status' => 'pending']), 'module' => 'finance',
        ]];
    }

    private static function overdueBooks(): array
    {
        $overdue = BookIssue::overdue()->count();
        if ($overdue === 0) return [];

        return [[
            'id' => 'overdue-books', 'priority' => 'critical', 'icon' => 'bi-journal-x', 'color' => 'danger',
            'title' => $overdue . ' overdue library book(s)',
            'body' => 'Books past their due date — collect returns or charge fines',
            'count' => $overdue, 'url' => route('library.issues', ['scope' => 'overdue']), 'module' => 'library',
        ]];
    }

    private static function upcomingExams(): array
    {
        $exams = Exam::where('status', '!=', 'completed')
            ->where('starts_on', '>=', today())
            ->orderBy('starts_on')
            ->take(3)
            ->get();

        if ($exams->isEmpty()) return [];

        return $exams->map(fn ($exam) => [
            'id' => 'exam-' . $exam->id, 'priority' => 'info', 'icon' => 'bi-journal-check', 'color' => 'info',
            'title' => $exam->name . ' starts ' . $exam->starts_on->format('j M Y'),
            'body' => ($exam->schoolClass?->name ?? 'All classes') . ' — ' . $exam->starts_on->diffForHumans(),
            'count' => 1, 'url' => route('exams.index'), 'module' => 'examination',
        ])->toArray();
    }

    private static function upcomingEvents(): array
    {
        $events = Event::where('event_date', '>=', today())->orderBy('event_date')->take(3)->get();
        if ($events->isEmpty()) return [];

        return $events->map(fn ($event) => [
            'id' => 'event-' . $event->id, 'priority' => 'success', 'icon' => 'bi-calendar-heart', 'color' => 'success',
            'title' => $event->title,
            'body' => $event->event_date->format('l, j M Y') . ($event->location ? ' · ' . $event->location : ''),
            'count' => 1, 'url' => route('events.index'), 'module' => 'operations',
        ])->toArray();
    }

    private static function expiringNotices(): array
    {
        $recent = Notice::where('is_published', true)
            ->where('publish_date', '>=', now()->subDays(3))
            ->count();

        if ($recent === 0) return [];

        return [[
            'id' => 'recent-notices', 'priority' => 'info', 'icon' => 'bi-megaphone', 'color' => 'info',
            'title' => $recent . ' notice(s) published in last 3 days',
            'body' => 'Recent notices — review and manage in the Operations module',
            'count' => $recent, 'url' => route('notices.index'), 'module' => 'operations',
        ]];
    }

    private static function missingInfo(): array
    {
        $missing = Student::whereIn('status', ['active', 'admitted', 'promoted'])
            ->where(function ($q) {
                $q->whereNull('dob')->orWhereNull('phone')->orWhereNull('emergency_contact')->orWhereNull('class_id');
            })
            ->count();

        if ($missing === 0) return [];

        return [[
            'id' => 'missing-info', 'priority' => 'warning', 'icon' => 'bi-person-exclamation', 'color' => 'warning',
            'title' => $missing . ' students have incomplete information',
            'body' => 'Missing: DOB, phone, emergency contact, or class assignment',
            'count' => $missing, 'url' => route('students.index'), 'module' => 'students',
        ]];
    }

    private static function missingDocuments(): array
    {
        // Use DB query instead of loading all IDs into memory
        $totalStudents = Student::whereIn('status', ['active', 'admitted', 'promoted'])->count();
        $withDocs = DB::table('documents')
            ->where('documentable_type', Student::class)
            ->distinct('documentable_id')
            ->count('documentable_id');
        $missing = $totalStudents - $withDocs;

        if ($missing <= 0) return [];

        return [[
            'id' => 'missing-docs', 'priority' => 'warning', 'icon' => 'bi-folder-minus', 'color' => 'warning',
            'title' => $missing . ' students have no uploaded documents',
            'body' => 'Upload birth certificates, admission forms, and other required documents',
            'count' => $missing, 'url' => route('students.index'), 'module' => 'students',
        ]];
    }

    private static function incompleteMarks(): array
    {
        // Use a single query with JOIN instead of looping
        $incomplete = DB::table('exams')
            ->whereIn('exams.status', ['running', 'completed'])
            ->join(DB::raw('(SELECT exam_id, COUNT(DISTINCT student_id) as marks_count FROM marks GROUP BY exam_id) as m'), 'exams.id', '=', 'm.exam_id')
            ->join(DB::raw('(SELECT class_id, COUNT(*) as student_count FROM students WHERE status IN ("active","promoted") GROUP BY class_id) as s'), 'exams.class_id', '=', 's.class_id')
            ->whereRaw('m.marks_count < s.student_count')
            ->count('exams.id');

        if ($incomplete === 0) return [];

        return [[
            'id' => 'incomplete-marks', 'priority' => 'info', 'icon' => 'bi-pencil-square', 'color' => 'info',
            'title' => $incomplete . ' exam(s) have incomplete marks entry',
            'body' => 'Some students are missing marks — complete entry for accurate results',
            'count' => $incomplete, 'url' => route('exams.entry'), 'module' => 'examination',
        ]];
    }
}
