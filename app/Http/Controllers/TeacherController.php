<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Document;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $teachers = Teacher::query()
            ->withCount(['classes', 'subjects'])
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('teacher_id', 'like', '%'.$request->q.'%')
                    ->orWhere('designation', 'like', '%'.$request->q.'%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('teachers.index', compact('teachers'));
    }

    public function create(): View
    {
        return view('teachers.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['teacher_id'] = $this->nextTeacherId();
        if ($request->hasFile('photo')) {
            $data['photo'] = Media::storeImage($request->file('photo'), 'teachers');
        }

        $teacher = Teacher::create($data);
        $teacher->classes()->sync($request->input('class_ids', []));
        $teacher->subjects()->sync($request->input('subject_ids', []));

        return redirect()->route('teachers.show', $teacher)->with('success', "Teacher {$teacher->name} added successfully.");
    }

    public function show(Teacher $teacher): View
    {
        $teacher->load(['classes', 'subjects', 'documents', 'classTeacherSections.schoolClass']);

        // Attendance-related snapshot for the classes this teacher is assigned to
        $threshold = (int) school_setting('attendance_threshold', 75);
        $classIds = $teacher->classes->pluck('id');
        $students = Student::whereIn('class_id', $classIds)->whereIn('status', ['active', 'admitted', 'promoted'])->get(['id', 'name']);
        $flagged = collect();
        if ($students->count()) {
            $rows = Attendance::whereIn('student_id', $students->pluck('id'))
                ->where('date', '>=', today()->subDays(30))
                ->selectRaw('student_id, COUNT(*) as total, SUM(status IN ("present","late")) as present')
                ->groupBy('student_id')
                ->get()
                ->keyBy('student_id');

            $flagged = $students
                ->filter(function ($s) use ($rows, $threshold) {
                    $r = $rows->get($s->id);

                    return $r && $r->total >= 5 && ($r->present / $r->total * 100) < $threshold;
                })
                ->take(6);
        }

        return view('teachers.show', compact('teacher', 'flagged', 'threshold'));
    }

    public function edit(Teacher $teacher): View
    {
        return view('teachers.edit', array_merge(['teacher' => $teacher], $this->formData()));
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $data = $this->validateData($request, $teacher->id);
        if ($request->hasFile('photo')) {
            $data['photo'] = Media::storeImage($request->file('photo'), 'teachers');
        }

        $teacher->update($data);
        $teacher->classes()->sync($request->input('class_ids', []));
        $teacher->subjects()->sync($request->input('subject_ids', []));

        return redirect()->route('teachers.show', $teacher)->with('success', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        if ($teacher->classTeacherSections()->exists()) {
            $teacher->classTeacherSections()->update(['class_teacher_id' => null]);
        }

        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teacher record deleted.');
    }

    public function storeDocument(Request $request, Teacher $teacher): RedirectResponse
    {
        $request->validate([
            'category' => ['required', 'string', 'max:60'],
            'title' => ['nullable', 'string', 'max:150'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp,xls,xlsx', 'max:5120'],
        ]);

        $file = $request->file('file');
        $teacher->documents()->create([
            'category' => $request->category,
            'title' => $request->title ?: $file->getClientOriginalName(),
            'path' => Media::storeDocument($file, 'documents/teachers/'.$teacher->id),
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function destroyDocument(Teacher $teacher, Document $document): RedirectResponse
    {
        $this->authorizeDocument($teacher, $document);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }

    protected function authorizeDocument(Teacher $teacher, Document $document): void
    {
        abort_if($document->documentable_type !== Teacher::class || $document->documentable_id !== $teacher->id, 404);
    }

    protected function formData(): array
    {
        return [
            'classes' => SchoolClass::orderBy('name')->get(),
            'subjects' => Subject::with('schoolClass')->orderBy('name')->get(),
            'genders' => ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'],
            'statuses' => ['active' => 'Active', 'inactive' => 'Inactive', 'on_leave' => 'On Leave'],
        ];
    }

    protected function validateData(Request $request, ?int $ignore = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'dob' => ['nullable', 'date', 'before:today'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('teachers')->ignore($ignore)],
            'address' => ['nullable', 'string', 'max:500'],
            'qualification' => ['nullable', 'string', 'max:120'],
            'designation' => ['nullable', 'string', 'max:120'],
            'joining_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['active', 'inactive', 'on_leave'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'class_ids' => ['nullable', 'array'],
            'class_ids.*' => ['exists:classes,id'],
            'subject_ids' => ['nullable', 'array'],
            'subject_ids.*' => ['exists:subjects,id'],
        ]);
    }

    protected function nextTeacherId(): string
    {
        $last = Teacher::withTrashed()->orderByDesc('id')->value('teacher_id');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return 'TCH-'.date('Y').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
