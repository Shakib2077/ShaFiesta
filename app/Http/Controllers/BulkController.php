<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Staff;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\AcademicYear;
use App\Models\FeeStructure;
use App\Models\FeeAssignment;
use App\Models\Attendance;
use App\Models\Mark;
use App\Models\Exam;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BulkController extends Controller
{
    // ─── Bulk Operations Center ───
    public function index(): \Illuminate\View\View
    {
        return view('bulk.index');
    }

    // ─── Bulk Student Import (CSV) ───
    public function importStudents(Request $request): \Illuminate\Http\RedirectResponse
    {
        if (!$request->hasFile('csv')) {
            return back()->with('error', 'Please upload a CSV file.');
        }
        $file = $request->file('csv');
        $rows = array_map('str_getcsv', file($file->getRealPath()));
        $headers = array_shift($rows);
        $imported = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($rows as $index => $row) {
                $data = array_combine($headers, $row);
                if (empty($data['name'] ?? '')) {
                    $errors[] = "Row " . ($index + 2) . ": Missing name";
                    continue;
                }
                Student::create([
                    'name' => $data['name'] ?? '',
                    'student_id' => $data['student_id'] ?? 'STU-' . str_pad(Student::max('id') + 1, 4, '0', STR_PAD_LEFT),
                    'admission_number' => $data['admission_number'] ?? 'ADM-' . str_pad(Student::max('id') + 1, 4, '0', STR_PAD_LEFT),
                    'gender' => $data['gender'] ?? 'male',
                    'dob' => $data['dob'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'address' => $data['address'] ?? null,
                    'class_id' => $data['class_id'] ?? null,
                    'section_id' => $data['section_id'] ?? null,
                    'academic_year_id' => $data['academic_year_id'] ?? null,
                    'status' => 'active',
                    'admission_date' => $data['admission_date'] ?? now()->format('Y-m-d'),
                ]);
                $imported++;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }

        return back()->with('success', "Successfully imported {$imported} student(s)." . ($errors ? ' ' . count($errors) . ' rows skipped.' : ''));
    }

    // ─── Bulk Fee Assignment ───
    public function bulkFeeAssignment(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'class_id' => 'required|integer',
            'fee_structure_id' => 'required|integer',
        ]);

        $structure = FeeStructure::findOrFail($request->fee_structure_id);
        $students = Student::active()
            ->where('class_id', $request->class_id)
            ->when($request->section_id, fn($q) => $q->where('section_id', $request->section_id))
            ->get();

        $count = 0;
        foreach ($students as $student) {
            $exists = FeeAssignment::where('student_id', $student->id)
                ->where('fee_structure_id', $structure->id)
                ->exists();
            if (!$exists) {
                FeeAssignment::create([
                    'student_id' => $student->id,
                    'fee_structure_id' => $structure->id,
                    'amount' => $structure->amount,
                    'discount' => 0,
                    'paid' => 0,
                    'status' => 'pending',
                ]);
                $count++;
            }
        }

        return back()->with('success', "Fee structure assigned to {$count} student(s).");
    }

    // ─── Bulk Attendance ───
    public function bulkAttendance(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'class_id' => 'required|integer',
            'section_id' => 'required|integer',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,leave',
        ]);

        $students = Student::active()
            ->where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->get();

        $count = 0;
        foreach ($students as $student) {
            Attendance::updateOrCreate(
                ['student_id' => $student->id, 'date' => $request->date],
                ['status' => $request->status]
            );
            $count++;
        }

        return back()->with('success', "Attendance marked for {$count} student(s).");
    }

    // ─── Bulk Status Update ───
    public function bulkStatusUpdate(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'student_ids' => 'required|array',
            'status' => 'required|in:active,inactive,transferred,graduated',
        ]);

        Student::whereIn('id', $request->student_ids)->update(['status' => $request->status]);

        return back()->with('success', count($request->student_ids) . ' student(s) updated.');
    }

    // ─── Bulk Marks Import (CSV) ───
    public function importMarks(Request $request): \Illuminate\Http\RedirectResponse
    {
        if (!$request->hasFile('csv')) {
            return back()->with('error', 'Please upload a CSV file.');
        }
        $request->validate([
            'exam_id' => 'required|integer',
            'subject_id' => 'required|integer',
        ]);

        $file = $request->file('csv');
        $rows = array_map('str_getcsv', file($file->getRealPath()));
        $headers = array_shift($rows);
        $imported = 0;

        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                $data = array_combine($headers, $row);
                $student = Student::where('student_id', $data['student_id'] ?? '')->first();
                if (!$student) continue;

                $subject = Subject::find($request->subject_id);
                $fullMarks = $subject?->full_marks ?? 100;
                $obtained = min((float)($data['marks'] ?? 0), $fullMarks);

                Mark::updateOrCreate(
                    ['exam_id' => $request->exam_id, 'student_id' => $student->id, 'subject_id' => $request->subject_id],
                    ['obtained_marks' => $obtained]
                );
                $imported++;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }

        return back()->with('success', "Marks imported for {$imported} student(s).");
    }

    // ─── Bulk ID Card Generation ───
    public function bulkIdCards(Request $request): \Symfony\Component\HttpFoundation\Response
    {
        $query = Student::active()->with(['schoolClass', 'section', 'academicYear']);
        if ($request->class_id) $query->where('class_id', $request->class_id);
        if ($request->section_id) $query->where('section_id', $request->section_id);
        $students = $query->orderBy('roll')->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('documents.bulk-id-cards', compact('students'))
            ->setPaper('a4', 'portrait');
        return $pdf->download('Student-ID-Cards.pdf');
    }

    // ─── Print Center ───
    public function printCenter(): \Illuminate\View\View
    {
        $classes = SchoolClass::orderBy('name')->get();
        $years = AcademicYear::orderByDesc('start_date')->get();
        return view('bulk.print-center', compact('classes', 'years'));
    }
}
