<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function mark(Request $request): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        $sections = collect();
        $students = collect();
        $existing = collect();
        $savedFor = null;

        $date = $request->filled('date') ? Carbon::parse($request->date) : today();
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;
        $sectionId = $request->filled('section_id') ? (int) $request->section_id : null;

        if ($classId && $sectionId) {
            $sections = SchoolClass::find($classId)?->sections()->orderBy('name')->get() ?? collect();
            $students = Student::with(['section'])
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->whereIn('status', ['active', 'admitted', 'promoted'])
                ->orderBy('roll')
                ->orderBy('name')
                ->get();

            if ($students->count()) {
                $existing = Attendance::whereIn('student_id', $students->pluck('id'))
                    ->whereDate('date', $date)
                    ->get()
                    ->keyBy('student_id');
                $savedFor = $existing->count() ? $date : null;
            }
        }

        $years = AcademicYear::orderByDesc('start_date')->get();

        return view('attendance.mark', compact('classes', 'sections', 'students', 'existing', 'date', 'classId', 'sectionId', 'savedFor', 'years'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'date' => ['required', 'date'],
            'class_id' => ['required', 'exists:classes,id'],
            'section_id' => ['required', 'exists:sections,id'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'attendance' => ['required', 'array', 'min:1'],
            'attendance.*' => ['required', Rule::in(Attendance::STATUSES)],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $date = Carbon::parse($request->date);
        $yearId = $request->academic_year_id ?: current_academic_year()?->id;
        $classId = (int) $request->class_id;
        $sectionId = (int) $request->section_id;
        $statuses = $request->input('attendance');
        $markedBy = auth()->id();

        DB::transaction(function () use ($statuses, $date, $classId, $sectionId, $yearId, $markedBy, $request) {
            foreach ($statuses as $studentId => $status) {
                // Duplicate prevention is enforced by the (student_id, date) unique index;
                // re-saving simply overwrites the existing entry for the day.
                Attendance::updateOrCreate(
                    ['student_id' => (int) $studentId, 'date' => $date->toDateString()],
                    [
                        'academic_year_id' => $yearId,
                        'class_id' => $classId,
                        'section_id' => $sectionId,
                        'status' => $status,
                        'remarks' => $request->remarks,
                        'marked_by' => $markedBy,
                    ]
                );
            }
        });

        $counts = collect($statuses)->countBy();

        return redirect()
            ->route('attendance.mark', ['date' => $date->toDateString(), 'class_id' => $classId, 'section_id' => $sectionId])
            ->with('success', 'Attendance saved for '.$date->format('j M Y').' — '.$counts->get('present', 0).' present, '.$counts->get('absent', 0).' absent, '.$counts->get('late', 0).' late, '.$counts->get('leave', 0).' leave.');
    }

    public function destroy(Request $request, string $date): RedirectResponse
    {
        $date = Carbon::parse($date);
        $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'section_id' => ['required', 'exists:sections,id'],
        ]);

        $studentIds = Student::where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->pluck('id');

        Attendance::whereDate('date', $date)->whereIn('student_id', $studentIds)->delete();

        return back()->with('success', 'Attendance for '.$date->format('j M Y').' was cleared. You can re-mark it.');
    }

    public function history(Request $request): View
    {
        $query = Attendance::query()
            ->with(['student:id,name,student_id,photo,roll', 'schoolClass', 'section'])
            ->when($request->filled('date'), fn ($q) => $q->whereDate('date', $request->date))
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->class_id))
            ->when($request->filled('section_id'), fn ($q) => $q->where('section_id', $request->section_id))
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('month'), function ($q) use ($request) {
                $month = Carbon::parse($request->month.'-01');
                $q->whereYear('date', $month->year)->whereMonth('date', $month->month);
            });

        $records = (clone $query)->orderByDesc('date')->orderBy('class_id')->paginate(25)->withQueryString();

        $summary = (clone $query)
            ->selectRaw("SUM(status = 'present') as present, SUM(status = 'absent') as absent, SUM(status = 'late') as late, SUM(status = 'leave') as leave_count")
            ->first();

        $classes = SchoolClass::orderBy('name')->get();

        return view('attendance.history', compact('records', 'summary', 'classes'));
    }

    // ------- Reports ----------

    public function reportsIndex(): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        $students = Student::whereIn('status', ['active', 'admitted', 'promoted'])->orderBy('name')->get();

        return view('attendance.reports-index', compact('classes', 'students'));
    }

    public function reportDaily(Request $request): View
    {
        $date = $request->filled('date') ? Carbon::parse($request->date) : today();
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;

        $query = Student::with(['section'])
            ->when($classId, fn ($q) => $q->where('class_id', $classId))
            ->whereIn('status', ['active', 'admitted', 'promoted']);

        $students = (clone $query)->orderBy('class_id')->orderBy('roll')->get();

        $rows = Attendance::whereDate('date', $date)->get()->keyBy('student_id');
        $summary = (clone $query)->pluck('id');

        $counts = [
            'present' => $rows->where('status', 'present')->count(),
            'absent' => $rows->where('status', 'absent')->count(),
            'late' => $rows->where('status', 'late')->count(),
            'leave' => $rows->where('status', 'leave')->count(),
            'unmarked' => $students->count() - $rows->count(),
            'total' => $students->count(),
        ];

        $classes = SchoolClass::orderBy('name')->get();

        return view('attendance.reports.daily', compact('students', 'rows', 'date', 'classes', 'classId', 'counts'));
    }

    public function reportClass(Request $request): View
    {
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;
        $month = $request->filled('month') ? Carbon::parse($request->month.'-01') : today()->startOfMonth();

        $classes = SchoolClass::orderBy('name')->get();
        $days = collect();

        if ($classId) {
            $class = SchoolClass::find($classId);
            $students = Student::with(['section'])->where('class_id', $classId)->whereIn('status', ['active', 'admitted', 'promoted'])->orderBy('roll')->get();

            $attendances = Attendance::where('class_id', $classId)
                ->whereYear('date', $month->year)
                ->whereMonth('date', $month->month)
                ->get();

            $days = $attendances->groupBy(fn ($a) => $a->date->format('Y-m-d'))->keys()->sort()->values();

            $studentStats = $students->map(function ($student) use ($attendances, $days) {
                $rows = $attendances->where('student_id', $student->id);
                $total = $rows->count();
                $byDate = $rows->keyBy(fn ($a) => $a->date->format('Y-m-d'));
                $dayCells = $days->mapWithKeys(fn ($d) => [$d => $byDate->get($d)]);

                return [
                    'student' => $student,
                    'days' => $dayCells,
                    'present' => $rows->where('status', 'present')->count(),
                    'absent' => $rows->where('status', 'absent')->count(),
                    'late' => $rows->where('status', 'late')->count(),
                    'leave' => $rows->where('status', 'leave')->count(),
                    'total' => $total,
                    'pct' => $total ? round($rows->whereIn('status', ['present', 'late'])->count() / $total * 100, 1) : 0,
                ];
            });
        } else {
            $studentStats = collect();
            $students = collect();
        }

        return view('attendance.reports.class-report', compact('classes', 'classId', 'month', 'studentStats', 'days', 'students'));
    }

    public function reportStudent(Request $request): View
    {
        $classes = SchoolClass::orderBy('name')->get();
        $studentId = $request->filled('student_id') ? (int) $request->student_id : null;
        $student = $studentId ? Student::with(['schoolClass', 'section'])->find($studentId) : null;

        $monthly = collect();
        $recent = collect();

        if ($student) {
            $monthly = Attendance::where('student_id', $student->id)
                ->where('date', '>=', now()->subMonths(6)->startOfMonth())
                ->get()
                ->groupBy(fn ($a) => $a->date->format('M Y'))
                ->map(function ($rows) {
                    $total = $rows->count();

                    return [
                        'present' => $rows->where('status', 'present')->count(),
                        'absent' => $rows->where('status', 'absent')->count(),
                        'late' => $rows->where('status', 'late')->count(),
                        'leave' => $rows->where('status', 'leave')->count(),
                        'total' => $total,
                        'pct' => $total ? round($rows->whereIn('status', ['present', 'late'])->count() / $total * 100, 1) : 0,
                    ];
                });

            $recent = Attendance::where('student_id', $student->id)->latest('date')->limit(15)->get();
        }

        $students = Student::whereIn('status', ['active', 'admitted', 'promoted'])->orderBy('name')->get();

        return view('attendance.reports.student-report', compact('classes', 'students', 'student', 'monthly', 'recent', 'studentId'));
    }

    public function reportMonthly(Request $request): View
    {
        $month = $request->filled('month') ? Carbon::parse($request->month.'-01') : today()->startOfMonth();
        $classId = $request->filled('class_id') ? (int) $request->class_id : null;

        $base = Attendance::query()
            ->whereYear('date', $month->year)
            ->whereMonth('date', $month->month)
            ->when($classId, fn ($q) => $q->where('class_id', $classId));

        $byDay = (clone $base)->get()
            ->groupBy(fn ($a) => $a->date->format('Y-m-d'))
            ->map(function ($rows) {
                $total = $rows->count();

                return [
                    'present' => $rows->where('status', 'present')->count(),
                    'absent' => $rows->where('status', 'absent')->count(),
                    'late' => $rows->where('status', 'late')->count(),
                    'leave' => $rows->where('status', 'leave')->count(),
                    'total' => $total,
                    'pct' => $total ? round($rows->whereIn('status', ['present', 'late'])->count() / $total * 100, 1) : 0,
                ];
            })
            ->sortKeys();

        $summary = [
            'present' => (clone $base)->where('status', 'present')->count(),
            'absent' => (clone $base)->where('status', 'absent')->count(),
            'late' => (clone $base)->where('status', 'late')->count(),
            'leave' => (clone $base)->where('status', 'leave')->count(),
            'records' => (clone $base)->count(),
        ];

        $summary['pct'] = $summary['records'] ? round(($summary['present'] + $summary['late']) / $summary['records'] * 100, 1) : 0;

        $classes = SchoolClass::orderBy('name')->get();

        return view('attendance.reports.monthly-report', compact('month', 'classes', 'classId', 'byDay', 'summary'));
    }
}
