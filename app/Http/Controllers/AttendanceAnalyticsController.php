<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceAnalyticsController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->filled('from') ? Carbon::parse($request->from) : today()->subDays(29);
        $to = $request->filled('to') ? Carbon::parse($request->to) : today();
        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        $classId = $request->filled('class_id') ? (int) $request->class_id : null;
        $threshold = (int) school_setting('attendance_threshold', 75);

        $records = Attendance::query()
            ->with(['student:id,name,student_id,photo,roll,class_id,section_id', 'schoolClass', 'section'])
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->get();

        $enrolment = Student::query()
            ->whereIn('status', ['active', 'admitted', 'promoted'])
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->count();

        // --- Totals & status mix
        $summary = [
            'present' => $records->where('status', 'present')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'late' => $records->where('status', 'late')->count(),
            'leave' => $records->where('status', 'leave')->count(),
            'records' => $records->count(),
        ];
        $summary['pct'] = $summary['records'] ? round(($summary['present'] + $summary['late']) / $summary['records'] * 100, 1) : 0;

        // --- Daily trend (for line chart)
        $daily = $records->groupBy(fn ($a) => $a->date->format('Y-m-d'))
            ->map(fn ($rows) => round($rows->whereIn('status', ['present', 'late'])->count() / max(1, $rows->count()) * 100, 1))
            ->sortKeys();

        // --- Weekly buckets
        $weekly = $records->groupBy(fn ($a) => $a->date->startOfWeek()->format('d M'))
            ->map(fn ($rows) => round($rows->whereIn('status', ['present', 'late'])->count() / max(1, $rows->count()) * 100, 1));

        // --- Class-wise
        $classStats = SchoolClass::query()
            ->when($classId, fn ($q) => $q->where('id', $classId))
            ->withCount(['students' => fn ($q) => $q->whereIn('status', ['active', 'admitted', 'promoted'])])
            ->get()
            ->map(function ($class) use ($records) {
                $rows = $records->where('class_id', $class->id);

                return [
                    'class' => $class,
                    'total' => $class->students_count,
                    'records' => $rows->count(),
                    'pct' => $rows->count() ? round($rows->whereIn('status', ['present', 'late'])->count() / $rows->count() * 100, 1) : null,
                ];
            });

        // --- Per-student aggregation
        $students = $records->groupBy('student_id')->map(function ($rows) use ($enrolment, $threshold, $records) {
            $total = $rows->count();
            $presentish = $rows->whereIn('status', ['present', 'late'])->count();
            $pct = $total ? round($presentish / $total * 100, 1) : 0;

            return [
                'student' => $rows->first()->student,
                'class' => $rows->first()->schoolClass?->name,
                'section' => $rows->first()->section?->name,
                'total' => $total,
                'present' => $rows->where('status', 'present')->count(),
                'absent' => $rows->where('status', 'absent')->count(),
                'late' => $rows->where('status', 'late')->count(),
                'leave' => $rows->where('status', 'leave')->count(),
                'pct' => $pct,
                'flag' => $pct < $threshold,
            ];
        })->sortBy('pct');

        $lowAttendance = $students->filter(fn ($s) => $s['flag'])->take(8);
        $mostAbsent = $students->sortByDesc('absent')->filter(fn ($s) => $s['absent'] > 0)->take(5);
        $mostPunctual = $students->filter(fn ($s) => $s['total'] > 0)->sortByDesc('pct')->take(5);

        $lowestClasses = $classStats->filter(fn ($c) => $c['pct'] !== null)
            ->sortBy('pct')->take(3)->values();

        return view('attendance.analytics', compact(
            'summary', 'daily', 'weekly', 'classStats', 'students', 'lowAttendance',
            'mostAbsent', 'mostPunctual', 'lowestClasses', 'from', 'to', 'classId', 'threshold', 'enrolment'
        ));
    }
}
