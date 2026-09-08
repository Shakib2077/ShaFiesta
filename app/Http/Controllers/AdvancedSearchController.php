<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\FeeAssignment;
use App\Models\Mark;
use App\Models\SavedFilter;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdvancedSearchController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        $students = $this->applyFilters($request)->with(['schoolClass', 'section', 'academicYear'])->paginate(25)->withQueryString();
        $savedFilters = SavedFilter::where('user_id', auth()->id())->get();

        return view('search.index', [
            'students' => $students,
            'classes' => SchoolClass::orderBy('name')->get(),
            'sections' => Section::orderBy('name')->get(),
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'savedFilters' => $savedFilters,
            'filters' => $request->only([
                'academic_year_id', 'class_id', 'section_id', 'gender', 'status',
                'min_attendance', 'max_attendance', 'min_gpa', 'max_gpa',
                'fee_status', 'transport_status', 'library_status', 'at_risk',
                'search',
            ]),
        ]);
    }

    public function saveFilter(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        SavedFilter::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'filters' => $request->except(['name', '_token']),
        ]);

        return back()->with('success', 'Filter saved successfully.');
    }

    public function destroyFilter(SavedFilter $filter): \Illuminate\Http\RedirectResponse
    {
        $filter->delete();
        return back()->with('success', 'Filter deleted.');
    }

    public function export(Request $request): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $students = $this->applyFilters($request)->with(['schoolClass', 'section', 'academicYear'])->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="student-search-' . now()->format('Y-m-d') . '.csv"',
        ];

        return response()->stream(function () use ($students) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Student ID', 'Name', 'Class', 'Section', 'Gender', 'Status', 'Phone', 'Roll', 'Academic Year']);

            foreach ($students as $s) {
                fputcsv($handle, [
                    $s->student_id,
                    $s->name,
                    $s->schoolClass?->name ?? '',
                    $s->section?->name ?? '',
                    $s->gender,
                    $s->status,
                    $s->phone ?? '',
                    $s->roll ?? '',
                    $s->academicYear?->name ?? '',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    protected function applyFilters(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('student_id', 'like', "%{$s}%")
                  ->orWhere('admission_number', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Attendance filter
        if ($request->filled('min_attendance') || $request->filled('max_attendance')) {
            $min = (int) ($request->min_attendance ?? 0);
            $max = (int) ($request->max_attendance ?? 100);
            $studentIds = Student::query()
                ->whereIn('status', ['active', 'admitted', 'promoted'])
                ->whereHas('attendances')
                ->withCount(['attendances as total_att'])
                ->withCount(['attendances as present_att' => fn ($q) => $q->whereIn('status', ['present', 'late'])])
                ->get()
                ->filter(fn ($s) => $s->total_att > 0)
                ->filter(fn ($s) => round($s->present_att / $s->total_att * 100) >= $min && round($s->present_att / $s->total_att * 100) <= $max)
                ->pluck('id');
            $query->whereIn('id', $studentIds);
        }

        // GPA filter
        if ($request->filled('min_gpa') || $request->filled('max_gpa')) {
            $minGpa = (float) ($request->min_gpa ?? 0);
            $maxGpa = (float) ($request->max_gpa ?? 100);
            $studentIds = Student::query()
                ->whereHas('marks')
                ->withCount(['marks as marks_count'])
                ->get()
                ->filter(function ($s) use ($minGpa, $maxGpa) {
                    if ($s->marks_count === 0) return false;
                    $total = $s->marks->sum(fn ($m) => $m->subject?->full_marks ?? 0);
                    $obtained = $s->marks->sum('obtained_marks');
                    $pct = $total > 0 ? round($obtained / $total * 100, 1) : 0;
                    return $pct >= $minGpa && $pct <= $maxGpa;
                })
                ->pluck('id');
            $query->whereIn('id', $studentIds);
        }

        // Fee status filter
        if ($request->filled('fee_status')) {
            if ($request->fee_status === 'paid') {
                $query->whereDoesntHave('feeAssignments', fn ($q) => $q->where('status', '!=', 'paid'));
            } elseif ($request->fee_status === 'due') {
                $query->whereHas('feeAssignments', fn ($q) => $q->where('status', '!=', 'paid'));
            }
        }

        // Transport filter
        if ($request->filled('transport_status')) {
            if ($request->transport_status === 'assigned') {
                $query->whereHas('busAssignment');
            } elseif ($request->transport_status === 'not_assigned') {
                $query->whereDoesntHave('busAssignment');
            }
        }

        // Library filter
        if ($request->filled('library_status')) {
            if ($request->library_status === 'has_issues') {
                $query->whereHas('bookIssues', fn ($q) => $q->whereNull('returned_at'));
            } elseif ($request->library_status === 'overdue') {
                $query->whereHas('bookIssues', fn ($q) => $q->whereNull('returned_at')->where('due_date', '<', now()));
            } elseif ($request->library_status === 'clear') {
                $query->whereDoesntHave('bookIssues', fn ($q) => $q->whereNull('returned_at'));
            }
        }

        // At-risk filter
        if ($request->filled('at_risk') && $request->at_risk === '1') {
            $threshold = 75;
            $lowAttIds = Student::query()
                ->whereIn('status', ['active', 'admitted', 'promoted'])
                ->whereHas('attendances', fn ($q) => $q->where('date', '>=', now()->subDays(30)))
                ->withCount(['attendances as total_att' => fn ($q) => $q->where('date', '>=', now()->subDays(30))])
                ->withCount(['attendances as present_att' => fn ($q) => $q->where('date', '>=', now()->subDays(30))->whereIn('status', ['present', 'late'])])
                ->get()
                ->filter(fn ($s) => $s->total_att >= 5 && $s->present_att / $s->total_att * 100 < $threshold)
                ->pluck('id');
            $query->whereIn('id', $lowAttIds);
        }

        return $query->orderBy('name');
    }
}
