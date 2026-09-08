<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Support\ConflictDetector;
use App\Support\Grade;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Request $request): View
    {
        $exams = Exam::query()
            ->with(['academicYear', 'schoolClass'])
            ->withCount('marks')
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->class_id))
            ->orderByDesc('starts_on')
            ->paginate(10)
            ->withQueryString();

        $classes = SchoolClass::orderBy('name')->get();

        return view('exams.index', compact('exams', 'classes'));
    }

    public function create(): View
    {
        return view('exams.create', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'statuses' => ['upcoming' => 'Upcoming', 'running' => 'Running', 'completed' => 'Completed'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        // Conflict detection
        $conflicts = ConflictDetector::checkExam(null, $data);
        if (!empty($conflicts['critical']) && !$request->boolean('force_save')) {
            return back()->withInput()->with('conflicts', $conflicts)
                ->with('error', 'Exam conflict detected. Please review and confirm to proceed.');
        }

        $data['created_by'] = auth()->id();
        $exam = Exam::create($data);

        $msg = empty($conflicts['warnings']) ? "Exam {$exam->name} scheduled successfully." : "Exam {$exam->name} scheduled with warnings.";
        return redirect()->route('exams.index')->with('success', $msg);
    }

    public function edit(Exam $exam): View
    {
        return view('exams.edit', [
            'exam' => $exam,
            'classes' => SchoolClass::orderBy('name')->get(),
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'statuses' => ['upcoming' => 'Upcoming', 'running' => 'Running', 'completed' => 'Completed'],
        ]);
    }

    public function update(Request $request, Exam $exam): RedirectResponse
    {
        $data = $this->validateData($request);

        // Conflict detection
        $conflicts = ConflictDetector::checkExam($exam->id, $data);
        if (!empty($conflicts['critical']) && !$request->boolean('force_save')) {
            return back()->withInput()->with('conflicts', $conflicts)
                ->with('error', 'Exam conflict detected. Please review and confirm to proceed.');
        }

        $exam->update($data);

        $msg = empty($conflicts['warnings']) ? 'Exam updated successfully.' : 'Exam updated with warnings.';
        return redirect()->route('exams.index')->with('success', $msg);
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $exam->delete();

        return back()->with('success', 'Exam and its marks were deleted.');
    }

    public function entry(Request $request): View
    {
        $exams = Exam::with(['schoolClass'])->whereIn('status', ['running', 'completed'])->orderByDesc('starts_on')->get();
        $subjects = Subject::with('schoolClass')->orderBy('name')->get();
        $classes = SchoolClass::orderBy('name')->get();
        $sections = Section::orderBy('name')->get();

        return view('exams.entry', compact('exams', 'subjects', 'classes', 'sections'));
    }

    public function marksForm(Request $request, Exam $exam): View
    {
        $request->validate(['subject_id' => ['required', 'exists:subjects,id']]);
        $subject = Subject::with('schoolClass')->findOrFail($request->subject_id);

        // Students of the exam class (or subject class fallback)
        $classId = $exam->class_id ?? $subject->class_id;
        $class = SchoolClass::findOrFail($classId);
        $sections = $class->sections()->orderBy('name')->get();

        $sectionId = $request->filled('section_id') ? (int) $request->section_id : $sections->first()?->id;

        $students = Student::with('section')
            ->where('class_id', $classId)
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->whereIn('status', ['active', 'admitted', 'promoted'])
            ->orderBy('roll')
            ->get();

        $existing = Mark::where('exam_id', $exam->id)
            ->where('subject_id', $subject->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        return view('exams.marks-form', compact('exam', 'subject', 'class', 'sections', 'sectionId', 'students', 'existing'));
    }

    public function marksSave(Request $request, Exam $exam): RedirectResponse
    {
        $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'marks' => ['required', 'array'],
            'marks.*.obtained' => ['required', 'numeric', 'min:0'],
        ]);

        $subject = Subject::findOrFail($request->subject_id);

        foreach ($request->input('marks') as $studentId => $entry) {
            $obtained = (int) round($entry['obtained']);
            if ($obtained > $subject->full_marks) {
                $obtained = $subject->full_marks;
            }
            $pct = $subject->full_marks > 0 ? $obtained / $subject->full_marks * 100 : 0;

            Mark::updateOrCreate(
                ['exam_id' => $exam->id, 'student_id' => $studentId, 'subject_id' => $subject->id],
                [
                    'obtained_marks' => $obtained,
                    'theory_marks' => $obtained,
                    'practical_marks' => 0,
                    'grade' => Grade::letter($pct),
                    'entered_by' => auth()->id(),
                ]
            );
        }

        return redirect()
            ->route('exams.marks-form', ['exam' => $exam->id, 'subject_id' => $subject->id, 'section_id' => $request->section_id])
            ->with('success', 'Marks saved for '.$subject->name.'.');
    }

    public function resultSheet(Exam $exam): View
    {
        $marks = Mark::where('exam_id', $exam->id)
            ->with(['student.schoolClass', 'student.section', 'subject'])
            ->get();

        $subjects = $marks->groupBy('subject_id');
        $students = $marks->groupBy('student_id')->map(function ($rows) {
            $possible = $rows->sum(fn ($r) => $r->subject->full_marks);
            $obtained = $rows->sum('obtained_marks');

            return [
                'student' => $rows->first()->student,
                'marks' => $rows,
                'total' => $obtained,
                'possible' => $possible,
                'pct' => $possible ? round($obtained / $possible * 100, 1) : 0,
                'grade' => Grade::letter($possible ? $obtained / $possible * 100 : 0),
            ];
        });

        return view('exams.result-sheet', compact('exam', 'marks', 'subjects', 'students'));
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after_or_equal:starts_on'],
            'status' => ['required', Rule::in(['upcoming', 'running', 'completed'])],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
