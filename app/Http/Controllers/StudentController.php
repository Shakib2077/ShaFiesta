<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\Document;
use App\Models\Exam;
use App\Models\FeeInvoice;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentStatusHistory;
use App\Support\Avatar;
use App\Support\Grade;
use App\Support\Media;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = Student::query()
            ->with(['schoolClass', 'section'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(function (Builder $b) use ($request) {
                    $b->where('name', 'like', '%'.$request->q.'%')
                        ->orWhere('student_id', 'like', '%'.$request->q.'%')
                        ->orWhere('admission_number', 'like', '%'.$request->q.'%');
                });
            })
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->class_id))
            ->when($request->filled('section_id'), fn ($q) => $q->where('section_id', $request->section_id))
            ->when($request->filled('status') && $request->status !== 'all', fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('gender') && $request->gender !== 'all', fn ($q) => $q->where('gender', $request->gender))
            ->orderByRaw('class_id IS NULL, class_id')
            ->orderBy('roll')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('students.index', $this->listData($students));
    }

    public function trash(Request $request): View
    {
        $students = Student::onlyTrashed()
            ->with(['schoolClass', 'section'])
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->orderByDesc('deleted_at')
            ->paginate(12)
            ->withQueryString();

        return view('students.trash', compact('students'));
    }

    public function restore(Student $student): RedirectResponse
    {
        $student->restore();

        return redirect()->route('students.index')->with('success', "{$student->name} has been restored.");
    }

    public function forceDestroy(Student $student): RedirectResponse
    {
        $student->forceDelete();

        return redirect()->route('students.trash')->with('success', 'Student record permanently deleted.');
    }

    public function create(): View
    {
        return view('students.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['student_id'] = $this->nextStudentId();
        $data['admission_number'] = $this->nextAdmissionNumber();
        $data['status'] = $data['status'] ?? ($request->admission_date ? 'admitted' : 'applied');

        if ($request->hasFile('photo')) {
            $data['photo'] = Media::storeImage($request->file('photo'), 'students');
        }

        $student = Student::create($data);
        $student->logActivity('admission', 'Student record created', "Admitted to {$student->full_class_name} (Roll {$student->roll})");
        $this->recordHistory($student, $student->status, 'Initial admission record');

        return redirect()->route('students.show', $student)->with('success', "Student {$student->name} admitted successfully. ID: {$student->student_id}");
    }

    public function show(Student $student): View
    {
        $student->load(['schoolClass', 'section', 'academicYear', 'documents', 'activities']);

        // Attendance summary (rolling 30 school days)
        $attSummary = Attendance::where('student_id', $student->id)
            ->where('date', '>=', now()->subDays(30))
            ->selectRaw("SUM(status = 'present') as present, SUM(status = 'absent') as absent, SUM(status = 'late') as late, SUM(status = 'leave') as leave_count, COUNT(*) as total")
            ->first();

        // Marks grouped per exam
        $results = Mark::where('student_id', $student->id)
            ->with(['exam', 'subject'])
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('exam_id');

        $examSummaries = $results->map(function ($marks, $examId) {
            $total = $marks->sum('obtained_marks');
            $possible = $marks->sum('subject.full_marks');
            $pct = $possible > 0 ? round($total / $possible * 100, 1) : 0;

            return [
                'exam' => $marks->first()->exam,
                'marks' => $marks,
                'total' => $total,
                'possible' => $possible,
                'percentage' => $pct,
                'grade' => Grade::letter($pct),
            ];
        });

        $invoices = FeeInvoice::where('student_id', $student->id)
            ->withCount('payments')
            ->latest()
            ->get();

        $promotions = $student->promotions()->with(['fromClass', 'toClass', 'fromSection', 'toSection', 'academicYear'])->latest()->get();

        // Academic journey: earliest → latest status rows grouped by class move
        $journey = StudentStatusHistory::where('student_id', $student->id)
            ->with(['schoolClass', 'section', 'academicYear'])
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        $history = StudentStatusHistory::where('student_id', $student->id)
            ->with(['schoolClass', 'section', 'academicYear'])
            ->latest()
            ->limit(15)
            ->get();

        return view('students.show', compact(
            'student', 'attSummary', 'examSummaries', 'invoices', 'promotions', 'journey', 'history'
        ));
    }

    public function edit(Student $student): View
    {
        return view('students.edit', array_merge(['student' => $student], $this->formData()));
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $this->validateData($request, $student->id);

        if ($request->hasFile('photo')) {
            $data['photo'] = Media::storeImage($request->file('photo'), 'students');
        }

        $classChanged = $student->class_id !== ($data['class_id'] ?? $student->class_id)
            || $student->section_id !== ($data['section_id'] ?? $student->section_id);

        $student->update($data);

        if ($classChanged) {
            $student->logActivity('transfer', 'Class / section changed', "Moved to {$student->full_class_name} (Roll {$student->roll})");
            $this->recordHistory($student, $student->status, 'Class or section updated');
        }

        return redirect()->route('students.show', $student)->with('success', 'Student record updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $name = $student->name;
        $student->delete();

        return redirect()->route('students.index')->with('success', "{$name} was moved to the recycle bin.");
    }

    public function updateStatus(Request $request, Student $student): RedirectResponse
    {
        $request->validate([
            'status' => ['required', Rule::in(Student::STATUSES)],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $student->update(['status' => $request->status]);
        $this->recordHistory($student, $request->status, $request->note ?: 'Status updated from profile');

        return back()->with('success', "Status changed to ".ucfirst($request->status).'.');
    }

    public function storeDocument(Request $request, Student $student): RedirectResponse
    {
        $allowed = ['birth_certificate', 'previous_result', 'admission_form', 'transfer_certificate', 'photo', 'other'];
        $request->validate([
            'category' => ['required', Rule::in($allowed)],
            'title' => ['nullable', 'string', 'max:150'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp,xls,xlsx', 'max:5120'],
        ]);

        $file = $request->file('file');
        $student->documents()->create([
            'category' => $request->category,
            'title' => $request->title ?: $file->getClientOriginalName(),
            'path' => Media::storeDocument($file, 'documents/students/'.$student->id),
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => auth()->id(),
        ]);

        $student->logActivity('document', 'Document uploaded', "Added ".str_replace('_', ' ', $request->category));

        return back()->with('success', 'Document uploaded securely.');
    }

    public function destroyDocument(Student $student, Document $document): RedirectResponse
    {
        abort_if($document->documentable_type !== Student::class || $document->documentable_id !== $student->id, 404);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $students = Student::query()
            ->with(['schoolClass', 'section'])
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->class_id))
            ->orderBy('class_id')
            ->orderBy('roll')
            ->get();

        $filename = 'students-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        return response()->stream(function () use ($students) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, ['Student ID', 'Admission No', 'Name', 'Class', 'Section', 'Roll', 'Gender', 'DOB', 'Blood Group', 'Phone', 'Guardian Contact', 'Status', 'Admission Date']);
            foreach ($students as $s) {
                fputcsv($out, [
                    $s->student_id, $s->admission_number, $s->name,
                    $s->schoolClass?->name, $s->section?->name, $s->roll,
                    ucfirst($s->gender), $s->dob?->format('Y-m-d'), $s->blood_group,
                    $s->phone, $s->emergency_contact, $s->status, $s->admission_date?->format('Y-m-d'),
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }

    public function idCard(Student $student): View
    {
        $qr = $this->qrDataUri(route('students.show', $student));

        return view('students.id-card', compact('student', 'qr'));
    }

    public function idCardPdf(Student $student)
    {
        $qr = $this->qrDataUri(route('students.show', $student));

        return Pdf::loadView('students.id-card-pdf', compact('student', 'qr'))
            ->setPaper([0, 0, 380, 250], 'landscape')
            ->download('ID-Card-'.$student->student_id.'.pdf');
    }

    protected function qrDataUri(string $content): string
    {
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel' => EccLevel::M,
            'scale' => 6,
            'imageBase64' => true,
        ]);

        return (new QRCode($options))->render($content);
    }

    protected function recordHistory(Student $student, string $status, ?string $note = null): void
    {
        StudentStatusHistory::create([
            'student_id' => $student->id,
            'status' => $status,
            'academic_year_id' => $student->academic_year_id,
            'class_id' => $student->class_id,
            'section_id' => $student->section_id,
            'roll' => $student->roll,
            'note' => $note,
            'changed_by' => auth()->id(),
        ]);
    }

    protected function listData($students): array
    {
        return [
            'students' => $students,
            'classes' => SchoolClass::orderBy('name')->get(),
            'sections' => Section::query()->when(request('class_id'), fn ($q) => $q->where('class_id', request('class_id')))->get(),
            'statuses' => Student::STATUSES,
        ];
    }

    protected function formData(): array
    {
        return [
            'classes' => SchoolClass::orderBy('name')->get(),
            'sections' => Section::all(),
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'genders' => ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'],
            'bloodGroups' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
            'religions' => ['Islam', 'Hinduism', 'Christianity', 'Buddhism', 'Other'],
            'statuses' => Student::STATUSES,
        ];
    }

    protected function nextStudentId(): string
    {
        $last = Student::withTrashed()->orderByDesc('id')->value('student_id');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return 'STD-'.date('Y').'-'.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    protected function nextAdmissionNumber(): string
    {
        $year = date('Y');
        $count = Student::withTrashed()->where('admission_number', 'like', 'ADM-'.$year.'-%')->count() + 1;

        return 'ADM-'.$year.'-'.str_pad((string) $count, 4, '0', STR_PAD_LEFT);
    }

    protected function validateData(Request $request, ?int $ignore = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'dob' => ['nullable', 'date', 'before:today'],
            'gender' => ['required', Rule::in(['male', 'female', 'other'])],
            'blood_group' => ['nullable', Rule::in(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])],
            'religion' => ['nullable', 'string', 'max:30'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'emergency_contact' => ['nullable', 'string', 'max:30'],
            'admission_date' => ['nullable', 'date'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'class_id' => ['nullable', 'exists:classes,id'],
            'section_id' => ['nullable', 'exists:sections,id'],
            'roll' => ['nullable', 'integer', 'min:1', 'max:9999'],
            'previous_school' => ['nullable', 'string', 'max:200'],
            'status' => ['nullable', Rule::in(Student::STATUSES)],
        ]);

        // Guard duplicate roll inside the same class + section
        if (! empty($data['roll']) && ! empty($data['class_id']) && ! empty($data['section_id'])) {
            $duplicate = Student::query()
                ->where('class_id', $data['class_id'])
                ->where('section_id', $data['section_id'])
                ->where('roll', $data['roll'])
                ->when($ignore, fn ($q) => $q->where('id', '!=', $ignore))
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'roll' => 'Roll number '.$data['roll'].' is already used in this class & section.',
                ]);
            }
        }

        return $data;
    }
}
