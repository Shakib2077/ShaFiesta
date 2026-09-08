<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Teacher;
use Barryvdh\DomPDF\Facade\Pdf;
use Chillerlan\QRCode\QRCode;
use Chillerlan\QRCode\QROptions;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DocumentGeneratorController extends Controller
{
    // ─── Student ID Card ───
    public function studentIdCard(Student $student): \Illuminate\View\View
    {
        $student->load(['schoolClass', 'section', 'academicYear']);
        return view('documents.student-id-card', compact('student'));
    }

    public function studentIdCardPdf(Student $student): \Symfony\Component\HttpFoundation\Response
    {
        $student->load(['schoolClass', 'section', 'academicYear']);
        $pdf = Pdf::loadView('documents.student-id-card-pdf', compact('student'))
            ->setPaper([85.6, 54], 'landscape'); // ID card size in mm
        return $pdf->download("ID-Card-{$student->student_id}.pdf");
    }

    // ─── Teacher ID Card ───
    public function teacherIdCard(Teacher $teacher): \Illuminate\View\View
    {
        $teacher->load(['subjects', 'classes']);
        return view('documents.teacher-id-card', compact('teacher'));
    }

    public function teacherIdCardPdf(Teacher $teacher): \Symfony\Component\HttpFoundation\Response
    {
        $teacher->load(['subjects', 'classes']);
        $pdf = Pdf::loadView('documents.teacher-id-card-pdf', compact('teacher'))
            ->setPaper([85.6, 54], 'landscape');
        return $pdf->download("Teacher-ID-{$teacher->teacher_id}.pdf");
    }

    // ─── Staff ID Card ───
    public function staffIdCard(Staff $staff): \Illuminate\View\View
    {
        return view('documents.staff-id-card', compact('staff'));
    }

    public function staffIdCardPdf(Staff $staff): \Symfony\Component\HttpFoundation\Response
    {
        $pdf = Pdf::loadView('documents.staff-id-card-pdf', compact('staff'))
            ->setPaper([85.6, 54], 'landscape');
        return $pdf->download("Staff-ID-{$staff->staff_id}.pdf");
    }

    // ─── Certificates ───
    public function index(Request $request): \Illuminate\View\View
    {
        $query = Certificate::with('student')->latest();
        if ($request->filled('type')) {
            $query->where('certificate_type', $request->type);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('certificate_number', 'like', "%{$s}%")
                  ->orWhere('issued_to_name', 'like', "%{$s}%")
                  ->orWhere('title', 'like', "%{$s}%");
            });
        }
        $certificates = $query->paginate(20);
        return view('documents.certificates', compact('certificates'));
    }

    public function create(): \Illuminate\View\View
    {
        return view('documents.certificate-form');
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validate([
            'certificate_type' => 'required|in:character,transfer,bonafide,achievement,study,merit',
            'entity_type' => 'required|in:student,teacher,staff',
            'entity_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'reason' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:2000',
            'issued_date' => 'required|date',
            'issued_by' => 'nullable|string|max:255',
        ]);

        // Resolve the entity
        $entityClass = match ($data['entity_type']) {
            'student' => Student::class,
            'teacher' => Teacher::class,
            'staff' => Staff::class,
        };
        $entity = $entityClass::findOrFail($data['entity_id']);
        $data['issued_to_name'] = $entity->name;
        $data['student_id'] = $data['entity_type'] === 'student' ? $data['entity_id'] : null;

        Certificate::create($data);

        return redirect()->route('documents.certificates')
            ->with('success', 'Certificate generated successfully.');
    }

    public function preview(Certificate $certificate): \Illuminate\View\View
    {
        $template = match ($certificate->certificate_type) {
            'transfer' => 'documents.certificates.transfer',
            'bonafide' => 'documents.certificates.bonafide',
            'character' => 'documents.certificates.character',
            'achievement' => 'documents.certificates.achievement',
            'study' => 'documents.certificates.study',
            'merit' => 'documents.certificates.merit',
            default => 'documents.certificates.character',
        };
        return view($template, compact('certificate'));
    }

    public function printPdf(Certificate $certificate): \Symfony\Component\HttpFoundation\Response
    {
        $template = match ($certificate->certificate_type) {
            'transfer' => 'documents.certificates.transfer-pdf',
            'bonafide' => 'documents.certificates.bonafide-pdf',
            'character' => 'documents.certificates.character-pdf',
            'achievement' => 'documents.certificates.achievement-pdf',
            'study' => 'documents.certificates.study-pdf',
            'merit' => 'documents.certificates.merit-pdf',
            default => 'documents.certificates.character-pdf',
        };
        $pdf = Pdf::loadView($template, compact('certificate'))
            ->setPaper('a4', 'portrait');
        return $pdf->download("{$certificate->certificate_type}-{$certificate->certificate_number}.pdf");
    }

    public function destroy(Certificate $certificate): \Illuminate\Http\RedirectResponse
    {
        $certificate->delete();
        return back()->with('success', 'Certificate deleted.');
    }

    // ─── Public QR Verification ───
    public function verifyCertificate(string $number): \Illuminate\View\View
    {
        $certificate = Certificate::where('certificate_number', $number)
            ->with('student:id,name,student_id,admission_number')
            ->first();

        return view('documents.verify', compact('certificate', 'number'));
    }

    // ─── Bulk ID Card Generation ───
    public function bulkStudentIdCards(Request $request): \Symfony\Component\HttpFoundation\Response
    {
        $query = Student::active()->with(['schoolClass', 'section', 'academicYear']);
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }
        $students = $query->orderBy('roll')->get();

        $pdf = Pdf::loadView('documents.bulk-id-cards', compact('students'))
            ->setPaper('a4', 'portrait');
        return $pdf->download('Student-ID-Cards.pdf');
    }

    // ─── Bulk Certificate Generation ───
    public function bulkCertificates(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'certificate_type' => 'required|in:character,transfer,bonafide,achievement,study,merit',
            'entity_type' => 'required|in:student,teacher,staff',
            'class_id' => 'required_if:entity_type,student|nullable|integer',
            'section_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'reason' => 'nullable|string|max:1000',
            'issued_by' => 'nullable|string|max:255',
        ]);

        $entityClass = match ($request->entity_type) {
            'student' => Student::class,
            'teacher' => Teacher::class,
            'staff' => Staff::class,
        };

        $query = $entityClass::query();
        if ($request->entity_type === 'student') {
            $query->active();
            if ($request->class_id) $query->where('class_id', $request->class_id);
            if ($request->section_id) $query->where('section_id', $request->section_id);
        }
        $entities = $query->get();
        $count = 0;

        foreach ($entities as $entity) {
            Certificate::create([
                'certificate_type' => $request->certificate_type,
                'entity_type' => $request->entity_type,
                'entity_id' => $entity->id,
                'issued_to_name' => $entity->name,
                'student_id' => $request->entity_type === 'student' ? $entity->id : null,
                'title' => $request->title,
                'reason' => $request->reason,
                'issued_date' => now(),
                'issued_by' => $request->issued_by,
            ]);
            $count++;
        }

        return back()->with('success', "{$count} certificate(s) generated successfully.");
    }
}
